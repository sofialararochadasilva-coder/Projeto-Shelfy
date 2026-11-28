<?php
namespace App\Controllers;

use App\Models\Desafio;
use App\Models\Sabedoria;

class DesafioController{
    public function responder(string $id = ''): void{
        // Aceita somente POST.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }

        // Verifica o login.
        if (empty($_SESSION['usuario_id'])) {
            header('Location: ' . url('auth/login'));
            exit;
        }

        // Verifica o CSRF.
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

        // Verifica o identificador.
        if (!ctype_digit($id) || (int) $id < 1) {
            http_response_code(400);
            exit('Desafio inválido.');
        }

        // O desafio precisa ser o de hoje.
        $desafio = Desafio::doDia();

        if (!$desafio || (int) $desafio['id_desafio'] !== (int) $id) {
            http_response_code(404);
            exit('Desafio não disponível.');
        }

        // Valida a alternativa.
        $alternativa = $_POST['alternativa'] ?? null;

        if (!is_string($alternativa) || !in_array(
                $alternativa,
                ['A', 'B', 'C', 'D'],
                true
            )) {
            http_response_code(422);
            exit('Selecione uma alternativa válida.');
        }
        $usuarioId = (int) $_SESSION['usuario_id'];

        // Impede uma segunda resposta.
        $resposta = Desafio::respostaDoUsuario(
            $usuarioId,
            (int) $id
        );

        if (!$resposta) {
            Desafio::registrarResposta(
                $usuarioId,
                (int) $id,
                $alternativa
            );
        }

        // Volta à página inicial.
        header('Location: ' . url('home/index'));
        exit;
    }

    public function historico(): void{
        // Verifica se o usuário está autenticado.
        if (empty($_SESSION['usuario_id'])) {
            header('Location: ' . url('auth/login'));
            exit;
        }

        // Identifica o leitor conectado.
        $usuarioId = (int) $_SESSION['usuario_id'];
        // Busca o histórico no MySQL.
        $historico = Desafio::historicoPorUsuario(
            $usuarioId
        );

        // Recupera os pontos de sabedoria.
        $sabedoria = Sabedoria::resumo($usuarioId);
        // Envia as informações para a View.
        $this->render('desafios/historico', [
            'title' => 'Histórico de desafios',
            'historico' => $historico,
            'sabedoria' => $sabedoria
        ]);
    }

    private function render( string $view,  array $data = []): void {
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