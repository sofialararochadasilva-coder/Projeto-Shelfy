<?php
namespace App\Controllers;

use App\Models\User;
use App\Models\Estatistica;
use App\Models\Sabedoria;

class PerfilController{
    // Mostra os dados do usuário autenticado.
    public function index(): void{
        if (empty($_SESSION['usuario_id'])) {
            header('Location: ' . url('auth/login'));
            exit;
        }
        $usuarioId = (int) $_SESSION['usuario_id'];
        $usuario = User::find($usuarioId);
        if (!$usuario) {
            http_response_code(404);
            exit('Usuário não encontrado.');
        }
        // Recupera as conquistas.
        $resumo = Estatistica::resumo($usuarioId);
        $sabedoria = Sabedoria::resumo($usuarioId);
        // Prepara o token dos formulários.
        $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
        // Recupera mensagens após um envio.
        $flash = $_SESSION['perfil_flash'] ?? null;
        unset($_SESSION['perfil_flash']);
        $this->render('perfil/index', [
            'title' => 'Meu perfil',
            'usuario' => $usuario,
            'resumo' => $resumo,
            'sabedoria' => $sabedoria,
            'csrf' => $_SESSION['csrf'],
            'flash' => $flash
        ]);
    }

    // Atualiza o nome e o e-mail.
    public function salvarDados(): void{
        $usuarioId = $this->validarRequisicao();
        $nome = is_string($_POST['nome'] ?? null)
            ? trim($_POST['nome'])
            : '';
        $email = is_string($_POST['email'] ?? null)
            ? trim($_POST['email'])
            : '';
        $old = [
            'nome' => $nome,
            'email' => $email
        ];
        // Valida o nome.
        if ($nome === '' || mb_strlen($nome) > 100) {
            $this->voltar(
                'erro',
                'Informe um nome com até 100 caracteres.',
                $old
            );
        }

        // Valida o e-mail.
        if (mb_strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->voltar(
                'erro',
                'Informe um e-mail válido.',
                $old
            );
        }

        // Impede e-mails duplicados.
        if (User::emailEmUsoPorOutro($email, $usuarioId)) {
            $this->voltar(
                'erro',
                'Este e-mail já pertence a outra conta.',
                $old
            );
        }

        try {
            User::atualizarDados(
                $usuarioId,
                $nome,
                $email
            );
        } catch (\PDOException $erro) {
            // Trata conflitos do índice UNIQUE.
            if ((int) ($erro->errorInfo[1] ?? 0) === 1062) {
                $this->voltar(
                    'erro',
                    'Este e-mail já está cadastrado.',
                    $old
                );
            }

            throw $erro;
        }

        $this->voltar(
            'sucesso',
            'Informações atualizadas com sucesso!'
        );
        $_SESSION['usuario_nome'] = $nome;
    }

    // Permite alterar a senha.
    public function alterarSenha(): void{
        $usuarioId = $this->validarRequisicao();
        $atual = $_POST['senha_atual'] ?? null;
        $nova = $_POST['nova_senha'] ?? null;
        $confirmacao = $_POST['confirmar_senha'] ?? null;
        if (
            !is_string($atual) ||
            !is_string($nova) ||
            !is_string($confirmacao)
        ) {
            $this->voltar(
                'erro',
                'Preencha os campos de senha corretamente.'
            );
        }

        // Confere a senha atual.
        if (!User::verificarSenha($usuarioId, $atual)) {
            $this->voltar(
                'erro',
                'A senha atual está incorreta.'
            );
        }

        // Valida a nova senha.
        if (mb_strlen($nova) < 8 || strlen($nova) > 72) {
            $this->voltar(
                'erro',
                'A nova senha deve ter pelo menos 8 caracteres e no máximo 72 bytes.'
            );
        }
        if ($nova !== $confirmacao) {
            $this->voltar(
                'erro',
                'As novas senhas não coincidem.'
            );
        }

        // Impede reutilizar a senha atual.
        if (User::verificarSenha($usuarioId, $nova)) {
            $this->voltar(
                'erro',
                'Escolha uma senha diferente da atual.'
            );
        }

        // Atualiza o hash no MySQL.
        User::atualizarSenha($usuarioId, $nova);
        // Renova o identificador da sessão.
        session_regenerate_id(true);
        $this->voltar(
            'sucesso',
            'Senha alterada com sucesso!'
        );
    }

    public function salvarFoto(): void{
        // Valida login, POST e CSRF.
        $usuarioId = $this->validarRequisicao();
        // Verifica se uma foto foi enviada.
        $foto = $_FILES['foto'] ?? null;
        if (!is_array($foto)) {
            $this->voltar('erro', 'Selecione uma foto.');
        }
        if (($foto['error'] ?? null) !== UPLOAD_ERR_OK) {
            $this->voltar(
                'erro',
                'Não foi possível receber a imagem.'
            );
        }
        // Limite de 2 MB.
        $limite = 2 * 1024 * 1024;
        if (
            !is_int($foto['size'] ?? null) ||
            $foto['size'] > $limite ||
            $foto['size'] <= 0
        ) {
            $this->voltar(
                'erro',
                'A imagem deve ter no máximo 2 MB.'
            );
        }
        $temporario = $foto['tmp_name'] ?? '';
        if (
            !is_string($temporario) ||
            !is_uploaded_file($temporario)
        ) {
            $this->voltar('erro', 'Arquivo inválido.');
        }
        // Verifica o conteúdo real do arquivo.
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($temporario);
        $tiposPermitidos = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];
        if (
            !is_string($mime) ||
            !isset($tiposPermitidos[$mime])
        ) {
            $this->voltar(
                'erro',
                'Envie uma imagem JPG, PNG ou WebP.'
            );
        }
        // Confere se o arquivo é reconhecido como imagem.
        $dimensoes = getimagesize($temporario);
        if (
            $dimensoes === false ||
            $dimensoes[0] > 4000 ||
            $dimensoes[1] > 4000
        ) {
            $this->voltar(
                'erro',
                'Imagem inválida ou muito grande.'
            );
        }
        // Local onde as fotos serão armazenadas.
        $pasta = dirname(__DIR__, 2)
            . '/public/uploads/perfis';
        if (!is_dir($pasta)) {
            if (!mkdir($pasta, 0755, true)) {
                $this->voltar(
                    'erro',
                    'Não foi possível preparar a pasta.'
                );
            }
        }
        // Gera um nome imprevisível para o arquivo.
        $nomeArquivo = bin2hex(random_bytes(16))
            . '.' . $tiposPermitidos[$mime];
        $destino = $pasta . '/' . $nomeArquivo;
        // Guarda a referência à foto anterior.
        $usuario = User::find($usuarioId);
        $fotoAnterior = $usuario['foto_perfil'] ?? null;
        // Move a nova foto para a pasta.
        if (!move_uploaded_file($temporario, $destino)) {
            $this->voltar(
                'erro',
                'Não foi possível salvar a foto.'
            );
        }
        try {
            // Atualiza o banco de dados.
            User::atualizarFoto($usuarioId, $nomeArquivo);
            $_SESSION['usuario_foto'] = $nomeArquivo;
        } catch (\Throwable $erro) {
            // Evita deixar a nova foto órfã.
            unlink($destino);
            throw $erro;
        }
        // Remove a foto anterior gerada pelo sistema.
        if (
            is_string($fotoAnterior) &&
            preg_match(
                '/\A[a-f0-9]{32}\.(jpg|png|webp)\z/',
                $fotoAnterior
            )
        ) {
            $caminhoAntigo = $pasta . '/' . $fotoAnterior;

            if (is_file($caminhoAntigo)) {
                unlink($caminhoAntigo);
            }
        }
        $this->voltar(
            'sucesso',
            'Foto de perfil atualizada com sucesso!'
        );
    }

    // Confere a autenticação, o método e o CSRF.
    private function validarRequisicao(): int{
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }
        if (empty($_SESSION['usuario_id'])) {
            http_response_code(401);
            exit('Faça login para continuar.');
        }
        $token = $_POST['csrf'] ?? null;
        $tokenSessao = $_SESSION['csrf'] ?? null;
        if (
            !is_string($token) ||
            !is_string($tokenSessao) ||
            $tokenSessao === '' ||
            !hash_equals($tokenSessao, $token)
        ) {
            http_response_code(403);
            exit('Token inválido.');
        }
        return (int) $_SESSION['usuario_id'];
    }

    // Guarda uma mensagem e retorna ao perfil.
    private function voltar(
        string $tipo,
        string $mensagem,
        array $old = []
    ): void {
        $_SESSION['perfil_flash'] = [
            'tipo' => $tipo,
            'mensagem' => $mensagem,
            'old' => $old
        ];

        header('Location: ' . url('perfil/index'));
        exit;
    }
    // Carrega a View dentro do layout principal.
    private function render(
        string $view,
        array $data = []
    ): void {
        $base = __DIR__ . '/../Views/';
        $renderFile = static function (
            string $__file,
            array $__data
        ): string {
            extract($__data, EXTR_SKIP);
            ob_start();
            require $__file;
            return ob_get_clean();
        };

        $content = $renderFile(
            $base . $view . '.php',
            $data
        );
        $vars = $data + ['content' => $content];
        echo $renderFile(
            $base . 'layouts/main.php',
            $vars
        );
    }
}