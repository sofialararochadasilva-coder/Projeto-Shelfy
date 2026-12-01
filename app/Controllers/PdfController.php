<?php
namespace App\Controllers;

use App\Models\Livro;
use App\Models\LivroPdf;
use App\Models\Leitura;
use App\Models\SessaoLeitura;

class PdfController{
    // Mostra o formulário de cadastro.
    public function create(): void{
        $this->somenteAdmin();
        $_SESSION['csrf'] ??= bin2hex(random_bytes(32));

        $this->render('pdf/form', [
            'title' => 'Cadastrar livro em PDF',
            'csrf' => $_SESSION['csrf'],
            'errors' => [],
            'old' => []
        ]);
    }

    // Recebe os dados e o arquivo PDF.
    public function store(): void{
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }

        $this->somenteAdmin();

        // Verifica o token de segurança.
        $token = $_POST['csrf'] ?? '';
        $esperado = $_SESSION['csrf'] ?? '';

        if (
            !is_string($token) ||
            !is_string($esperado) ||
            $esperado === '' ||
            !hash_equals($esperado, $token)
        ) {
            http_response_code(403);
            exit('Token de segurança inválido.');
        }

        // Recebe as informações do formulário.
        $dados = [];

        foreach (
            ['titulo', 'autor', 'genero', 'sinopse', 'capa_url']
            as $campo
        ) {
            $valor = $_POST[$campo] ?? '';

            $dados[$campo] = is_string($valor)
                ? trim($valor)
                : '';
        }

        $erros = [];

        // Verifica campos obrigatórios.
        foreach (
            ['titulo', 'autor', 'genero', 'sinopse']
            as $campo
        ) {
            if ($dados[$campo] === '') {
                $erros[] = "Preencha o campo $campo.";
            }
        }

        if (
            mb_strlen($dados['titulo']) > 200 ||
            mb_strlen($dados['autor']) > 150
        ) {
            $erros[] = 'Título ou autor muito longo.';
        }

        // Verifica o gênero.
        $generos = [
            'Romance',
            'Sociológico',
            'Conto',
            'Filosófico',
            'Poesia',
            'Outros'
        ];

        if (!in_array($dados['genero'], $generos, true)) {
            $erros[] = 'Escolha um gênero válido.';
        }

        // Verifica a URL da capa, caso informada.
        if ($dados['capa_url'] !== '') {
            $capa = $dados['capa_url'];

            $protocolo = strtolower(
                (string) parse_url($capa, PHP_URL_SCHEME)
            );

            if (
                strlen($capa) > 255 ||
                !filter_var($capa, FILTER_VALIDATE_URL) ||
                !in_array($protocolo, ['http', 'https'], true)
            ) {
                $erros[] = 'URL da capa inválida.';
            }
        }

        // Recebe o arquivo enviado.
        $arquivo = $_FILES['arquivo_pdf'] ?? null;

        if (
            !is_array($arquivo) ||
            ($arquivo['error'] ?? null) !== UPLOAD_ERR_OK
        ) {
            $erros[] = 'Não foi possível receber o PDF.';
        } else {

            $temporario = $arquivo['tmp_name'] ?? '';
            $tamanho = $arquivo['size'] ?? 0;

            // Limite de 15 MB.
            if (
                !is_string($temporario) ||
                !is_uploaded_file($temporario) ||
                !is_int($tamanho) ||
                $tamanho < 1 ||
                $tamanho > 15 * 1024 * 1024
            ) {
                $erros[] = 'O PDF deve ter no máximo 15 MB.';
            } else {

                // Verifica se realmente é um PDF.
                $mime = (new \finfo(FILEINFO_MIME_TYPE))
                    ->file($temporario);

                $assinatura = file_get_contents(
                    $temporario,
                    false,
                    null,
                    0,
                    5
                );

                if (
                    $mime !== 'application/pdf' ||
                    $assinatura !== '%PDF-'
                ) {
                    $erros[] = 'Arquivo PDF inválido.';
                }
            }
        }

        // Volta ao formulário se houver erros.
        if ($erros) {

            http_response_code(422);

            $this->render('pdf/form', [
                'title' => 'Cadastrar livro em PDF',
                'csrf' => $esperado,
                'errors' => $erros,
                'old' => $dados
            ]);

            return;
        }

        // Pasta onde os PDFs ficam armazenados.
        $pasta = dirname(__DIR__, 2)
            . '/storage/livros_pdf';

        if (
            !is_dir($pasta) &&
            !mkdir($pasta, 0750, true) &&
            !is_dir($pasta)
        ) {
            http_response_code(500);
            exit('Erro ao criar a pasta de PDFs.');
        }

        // Cria um nome aleatório para o arquivo.
        $nomePdf = bin2hex(random_bytes(16)) . '.pdf';

        $destino = $pasta . '/' . $nomePdf;

        if (!move_uploaded_file(
            $arquivo['tmp_name'],
            $destino
        )) {
            http_response_code(500);
            exit('Erro ao salvar o PDF.');
        }

        // Cadastra o livro no banco.
        try {

            LivroPdf::cadastrar(
                $dados['titulo'],
                $dados['autor'],
                $dados['genero'],
                $dados['sinopse'],
                $dados['capa_url'] ?: null,
                $nomePdf
            );

        } catch (\Throwable $erro) {

            // Remove o arquivo se o banco falhar.
            unlink($destino);

            error_log((string) $erro);

            http_response_code(500);

            exit('Erro ao cadastrar o livro.');
        }

        header('Location: ' . url('livro/index'));
        exit;
    }

    // Abre a página do leitor de PDF.

    public function ler(string $id = ''): void{
        $this->exigirLogin();

        // Busca o livro em PDF.
        $livro = $this->buscarPdf($id);
        $usuarioId = (int) $_SESSION['usuario_id'];
        $livroId = (int) $livro['id_livro'];

        // Verifica se o livro está na estante.
        $leitura = Leitura::buscarPorUsuarioLivro(
            $usuarioId,
            $livroId
        );

        // Recupera o tempo já registrado.
        $tempoTotal = $leitura
            ? SessaoLeitura::tempoTotal($usuarioId, $livroId)
            : 0;

        // Token de segurança para salvar o tempo.
        $_SESSION['csrf'] ??= bin2hex(random_bytes(32));

        $this->render('pdf/ler', [
            'title' => $livro['titulo'],
            'livro' => $livro,
            'leitura' => $leitura,
            'tempoTotal' => $tempoTotal,
            'csrf' => $_SESSION['csrf']
        ]);
    }

    // Entrega o arquivo PDF ao navegador.
    public function arquivo(string $id = ''): void{
        $this->exigirLogin();

        $livro = $this->buscarPdf($id);

        $nome = $livro['pdf_arquivo'];

        // Confere o nome gerado pelo sistema.
        if (!preg_match(
            '/\A[a-f0-9]{32}\.pdf\z/D',
            $nome
        )) {
            http_response_code(404);
            exit('PDF não encontrado.');
        }

        $caminho = dirname(__DIR__, 2)
            . '/storage/livros_pdf/' . $nome;

        if (
            !is_file($caminho) ||
            !is_readable($caminho)
        ) {
            http_response_code(404);
            exit('PDF não encontrado.');
        }

        header('Content-Type: application/pdf');

        header(
            'Content-Disposition: inline; filename="livro.pdf"'
        );

        header('Content-Length: ' . filesize($caminho));
        header('Cache-Control: private, no-store');
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');

        header(
            "Content-Security-Policy: frame-ancestors 'self'"
        );

        session_write_close();

        readfile($caminho);
        exit;
    }

    // Bloqueia usuários que não são administradores.
    private function somenteAdmin(): void{
        $this->exigirLogin();

        if (($_SESSION['usuario_tipo'] ?? '') !== 'admin') {
            http_response_code(403);

            exit(
                'Acesso permitido apenas para administradores.'
            );
        }
    }

    // Exige uma conta autenticada.
    private function exigirLogin(): void{
        if (empty($_SESSION['usuario_id'])) {
            header('Location: ' . url('auth/login'));
            exit;
        }
    }

    // Busca o livro cadastrado no banco.
    private function buscarPdf(string $id): array{
        if (!ctype_digit($id) || (int) $id < 1) {
            http_response_code(400);
            exit('ID inválido.');
        }

        $livro = Livro::find((int) $id);

        if (!$livro || empty($livro['pdf_arquivo'])) {
            http_response_code(404);
            exit('Livro em PDF não encontrado.');
        }

        return $livro;
    }

    // Carrega a View no layout principal do Shelfy.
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

        echo $renderFile(
            $base . 'layouts/main.php',
            $data + ['content' => $content]
        );
    }
}