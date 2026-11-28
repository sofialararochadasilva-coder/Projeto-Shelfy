<?php
namespace App\Controllers;
use App\Models\Estatistica;

class EstatisticasController {
    public function index(): void{
        // Verifica se existe um usuário autenticado.
        if (empty($_SESSION['usuario_id'])) {
            header('Location: ' . url('auth/login'));
            exit;
        }

        // Identifica o usuário conectado.
        $usuarioId = (int) $_SESSION['usuario_id'];

        // Recupera os dados do MySQL.
        $resumo = Estatistica::resumo($usuarioId);

        $tempos = Estatistica::tempoPorLivro($usuarioId);

        // Envia as informações à View.
        $this->render('estatisticas/index', [
            'title' => 'Minhas estatísticas',
            'resumo' => $resumo,
            'tempos' => $tempos
        ]);
    }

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