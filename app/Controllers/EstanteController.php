<?php
namespace App\Controllers;

use App\Models\Leitura;
use App\Models\Livro;
use App\Models\SessaoLeitura;

class EstanteController{
    // Exibe a estante do usuário
    public function index(): void{
        if (empty($_SESSION['usuario_id'])) {
            header('Location: ' . url('auth/login'));
            exit;
        }

        $usuarioId = (int) $_SESSION['usuario_id'];

        $leituras = Leitura::listarPorUsuario($usuarioId);
        $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
        $this->render('estante/index', [ 'title' => 'Minha estante', 'leituras' => $leituras, 'csrf' => $_SESSION['csrf']
        ]);
    }

    // Adiciona um livro à estante
    public function adicionar(string $id = ''): void{
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }

        if (empty($_SESSION['usuario_id'])) {
            header('Location: ' . url('auth/login'));
            exit;
        }

        // Proteção CSRF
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

        // Valida o identificador do livro
        if (!ctype_digit($id) || (int) $id < 1) {
            http_response_code(400);
            exit('ID inválido.');
        }

        // Confirma que o livro existe
        $livro = Livro::find((int) $id);

        if (!$livro) {
            http_response_code(404);
            exit('Livro não encontrado.');
        }

        $usuarioId = (int) $_SESSION['usuario_id'];

        // Registra a leitura no banco
        Leitura::iniciar($usuarioId, (int) $id);

        header('Location: ' . url('estante/index'));
        exit;
    }

    public function atualizar(string $id = ''): void {
        // 1. Aceita apenas requisições POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }

        // 2. Verifica se existe usuário autenticado
        if (empty($_SESSION['usuario_id'])) {
            header('Location: ' . url('auth/login'));
            exit;
        }

        // 3. Valida o identificador do livro
        if (!ctype_digit($id) || (int) $id < 1) {
            http_response_code(400);
            exit('Livro inválido.');
        }

        // 4. Verifica o token CSRF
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

        // 5. Recebe e valida o percentual
        $valor = $_POST['percentual'] ?? null;

        if (!is_string($valor)) {
            http_response_code(400);
            exit('Progresso inválido.');
        }

        $percentual = filter_var(
            $valor,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 0,
                    'max_range' => 100
                ]
            ]
        );

        if ($percentual === false) {
            http_response_code(400);
            exit('O progresso deve estar entre 0 e 100.');
        }

        // 6. Identifica o usuário autenticado
        $usuarioId = (int) $_SESSION['usuario_id'];

        // 7. Atualiza o progresso no MySQL
        Leitura::atualizarProgresso( $usuarioId, (int) $id, $percentual);

        // 8. Retorna à estante
        header('Location: ' . url('estante/index'));
        exit;
    }

    public function salvarPosicao(string $id = ''): void{
        header('Content-Type: application/json; charset=utf-8');
        // Aceita somente POST.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['ok' => false]);
            return;
        }
        // Verifica a autenticação.
        if (empty($_SESSION['usuario_id'])) {
            http_response_code(401);
            echo json_encode(['ok' => false]);
            return;
        }
        // Verifica o token CSRF.
        $token = $_POST['csrf'] ?? null;
        $tokenSessao = $_SESSION['csrf'] ?? null;
        if (
            !is_string($token) ||
            !is_string($tokenSessao) ||
            $tokenSessao === '' ||
            !hash_equals($tokenSessao, $token)
        ) {
            http_response_code(403);
            echo json_encode(['ok' => false]);
            return;
        }
        // Verifica o identificador do livro.
        if (!ctype_digit($id) || (int) $id < 1) {
            http_response_code(400);
            echo json_encode(['ok' => false]);
            return;
        }
        // Recebe a posição.
        $valor = $_POST['posicao'] ?? null;
        if (
            !is_string($valor) ||
            !ctype_digit($valor) ||
            (int) $valor > 10000
        ) {
            http_response_code(400);
            echo json_encode(['ok' => false]);
            return;
        }
        $usuarioId = (int) $_SESSION['usuario_id'];
        $livroId = (int) $id;
        // Verifica se o livro pertence à estante.
        $leitura = Leitura::buscarPorUsuarioLivro(
            $usuarioId,
            $livroId
        );
        if (!$leitura) {
            http_response_code(404);
            echo json_encode(['ok' => false]);
            return;
        }
        // Salva a posição no banco.
        Leitura::salvarPosicao(
            $usuarioId,
            $livroId,
            (int) $valor
        );
        // Responde ao JavaScript.
        echo json_encode(['ok' => true]);
    }

    public function registrarTempo(string $id): void{
        header('Content-Type: application/json; charset=utf-8');
        $responder = static function (
            int $codigo,
            bool $ok,
            string $mensagem = ''
        ): void {
            http_response_code($codigo);

            echo json_encode([
                'ok' => $ok,
                'mensagem' => $mensagem
            ]);

            exit;
        };

        // Somente POST.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $responder(405, false, 'Método inválido.');
        }

        // Somente usuários autenticados.
        if (empty($_SESSION['usuario_id'])) {
            $responder(401, false, 'Faça login.');
        }

        // Confere o CSRF.
        $token = $_POST['csrf'] ?? null;
        $tokenSessao = $_SESSION['csrf'] ?? null;

        if (
            !is_string($token) ||
            !is_string($tokenSessao) ||
            $tokenSessao === '' ||
            !hash_equals($tokenSessao, $token)
        ) {
            $responder(403, false, 'Token inválido.');
        }

        // Valida o livro.
        if (!ctype_digit($id) || (int) $id < 1) {
            $responder(400, false, 'Livro inválido.');
        }

        // Valida o intervalo: 1 a 10 segundos.
        $segundos = filter_var(
            $_POST['segundos'] ?? null,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                    'max_range' => 10
                ]
            ]
        );

        if ($segundos === false) {
            $responder(422, false, 'Tempo inválido.');
        }

        // Identificador único de cada intervalo.
        $chave = $_POST['chave_envio'] ?? null;

        if (
            !is_string($chave) ||
            !preg_match('/\A[a-f0-9]{32}\z/', $chave)
        ) {
            $responder(422, false, 'Chave inválida.');
        }
        $salvou = \App\Models\SessaoLeitura::registrarIntervaloSeguro(
            (int) $_SESSION['usuario_id'],
            (int) $id,
            $segundos,
            $chave
        );

        if (!$salvou) {
            $responder(
                422,
                false,
                'Leitura não encontrada ou não autorizada.'
            );
        }
        $responder(200, true, 'Intervalo registrado.');
    }

    public function concluir(string $id = ''): void{
        // Permite apenas requisições POST.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }

        // Verifica a autenticação.
        if (empty($_SESSION['usuario_id'])) {
            header('Location: ' . url('auth/login'));
            exit;
        }

        // Valida o ID do livro.
        if (!ctype_digit($id) || (int) $id < 1) {
            http_response_code(400);
            exit('Livro inválido.');
        }

        // Verifica o token CSRF.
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

        $usuarioId = (int) $_SESSION['usuario_id'];
        $livroId = (int) $id;

        // Confirma se o livro está na estante do usuário.
        $leitura = Leitura::buscarPorUsuarioLivro(
            $usuarioId,
            $livroId
        );

        if (!$leitura) {
            http_response_code(404);
            exit('Leitura não encontrada.');
        }

        // Evita concluir novamente.
        if ($leitura['status'] === 'concluido') {
            header('Location: ' . url('estante/concluidos'));
            exit;
        }

        // Registra a conclusão no MySQL.
        $salvou = Leitura::concluir(
            $usuarioId,
            $livroId
        );

        if (!$salvou) {
            http_response_code(500);
            exit('Não foi possível concluir a leitura.');
        }

        // Redireciona para os livros concluídos.
        header('Location: ' . url('estante/concluidos'));
        exit;
    }

    public function concluidos(): void{
        if (empty($_SESSION['usuario_id'])) {
            header('Location: ' . url('auth/login'));
            exit;
        }
        $usuarioId = (int) $_SESSION['usuario_id'];

        // Recupera os livros da estante.
        $leituras = Leitura::listarPorUsuario($usuarioId);
        // Mantém somente os livros concluídos.
        $concluidos = array_filter(
            $leituras,
            function (array $leitura): bool {
                return $leitura['status'] === 'concluido';
            }
        );
        $this->render('estante/concluidos', [
            'title' => 'Livros concluídos',
            'livros' => $concluidos
        ]);
    }

    // Carrega a View no layout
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