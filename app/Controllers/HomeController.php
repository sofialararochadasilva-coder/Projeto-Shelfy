<?php
namespace App\Controllers;

use App\Models\User;
use App\Validators\UserValidator;
use App\Models\Castelo;
use App\Models\Estatistica;
use App\Models\Desafio;
use App\Models\Sequencia;
use App\Models\Sabedoria;

class HomeController{
    public function index(): void{
        // Verifica se o leitor está conectado.
        if (empty($_SESSION['usuario_id'])) {
            header('Location: ' . url('auth/login'));
            exit;
        }

        $usuarioId = (int) $_SESSION['usuario_id'];

        // Recupera as estatísticas do usuário.
        $resumo = Estatistica::resumo($usuarioId);
        // Calcula a sequência de atividade do usuário.
        $sequencia = Sequencia::calcular($usuarioId);
        // Calcula os pontos de sabedoria do leitor.
        $sabedoria = Sabedoria::resumo($usuarioId);
        // Calcula a evolução do castelo.
        $castelo = Castelo::calcular(
            (int) $resumo['total_segundos']
        );

        $desafio = Desafio::doDia();
        $respostaDesafio = $desafio
            ? Desafio::respostaDoUsuario(
                $usuarioId,
                (int) $desafio['id_desafio']
            )
            : null;
        $_SESSION['csrf'] ??= bin2hex(random_bytes(32));

        // Envia as informações para a página inicial.
        $this->render('home/index', [
            'title' => 'Início',
            'resumo' => $resumo,
            'castelo' => $castelo,
            'desafio' => $desafio,
            'respostaDesafio' => $respostaDesafio,
            'csrf' => $_SESSION['csrf'],
            'sequencia' => $sequencia,
            'sabedoria' => $sabedoria,
        ]);
    }
 

    private function csrfToken(): string{
        session_status() === PHP_SESSION_NONE && session_start();
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    private function checkCsrf(): void{
        session_status() === PHP_SESSION_NONE && session_start();
        if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
            http_response_code(403);
            exit('Token inválido');
        }
    }

    private function render(string $view, array $data = []): void{
        $base = __DIR__ . '/../Views/';
        $renderFile = static function (string $__file, array $__data): string {
            extract($__data, EXTR_SKIP);
            ob_start();
            require $__file;
            return ob_get_clean();
        };
        $content = $renderFile($base . $view . '.php', $data);
        $vars = $data + ['content' => $content];
        echo $renderFile($base . 'layouts/main.php', $vars);
    }
}