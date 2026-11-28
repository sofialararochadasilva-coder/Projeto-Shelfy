<?php
namespace App\Controllers;

use App\Models\Castelo;
use App\Models\Estatistica;
use App\Models\Conquista;

class CasteloController{
    public function index(): void{
        // Verifica se o usuário está autenticado.
        if (empty($_SESSION['usuario_id'])) {
            header('Location: ' . url('auth/login'));
            exit;
        }

        $usuarioId = (int) $_SESSION['usuario_id'];
        // Calcula as conquistas do usuário.
        $conquistas = Conquista::listar($usuarioId);
        // Busca o tempo registrado no MySQL.
        $resumo = Estatistica::resumo($usuarioId);
        // Calcula a evolução do castelo.
        $castelo = Castelo::calcular(
            (int) $resumo['total_segundos']
        );

        $this->render('castelo/index', [
            'title' => 'Meu castelo',
            'castelo' => $castelo,
            'conquistas' => $conquistas,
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