<?php
namespace App\Controllers;

use App\Models\Livro;
use App\Models\AvaliacaoLivro;

class AvaliacaoController{
    // Exibe as avaliações de um livro.
    public function livro(string $id = ''): void{
        $usuarioId = $this->usuarioAutenticado();
        $livroId = $this->validarLivroId($id);
        $livro = Livro::find($livroId);
        if (!$livro) {
            http_response_code(404);
            exit('Livro não encontrado.');
        }
        $avaliacoes = AvaliacaoLivro::listar($livroId);
        $resumo = AvaliacaoLivro::resumo($livroId);
        $minhaAvaliacao = AvaliacaoLivro::buscarDoUsuario(
            $usuarioId,
            $livroId
        );
        $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
        $flash = $_SESSION['avaliacao_flash'] ?? null;
        unset($_SESSION['avaliacao_flash']);
        $this->render('avaliacoes/livro', [
            'title' => 'Avaliações do livro',
            'livro' => $livro,
            'avaliacoes' => $avaliacoes,
            'resumo' => $resumo,
            'minhaAvaliacao' => $minhaAvaliacao,
            'csrf' => $_SESSION['csrf'],
            'flash' => $flash
        ]);
    }

    // Recebe e salva uma avaliação.
    public function salvar(string $id = ''): void{
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }
        $usuarioId = $this->usuarioAutenticado();
        $livroId = $this->validarLivroId($id);
        $token = $_POST['csrf'] ?? null;
        $tokenSessao = $_SESSION['csrf'] ?? null;
        if (
            !is_string($token) ||
            !is_string($tokenSessao) ||
            $tokenSessao === '' ||
            !hash_equals($tokenSessao, $token)
        ) {
            http_response_code(403);
            exit('Token de segurança inválido.');
        }
        if (!Livro::find($livroId)) {
            http_response_code(404);
            exit('Livro não encontrado.');
        }
        // Nota obrigatória de 1 a 5.
        $nota = $_POST['nota'] ?? null;
        if (
            !is_string($nota) ||
            !in_array($nota, ['1', '2', '3', '4', '5'], true)
        ) {
            $this->voltar(
                $livroId,
                'erro',
                'Escolha uma nota de 1 a 5.'
            );
        }
        // Comentário opcional.
        $comentario = $_POST['comentario'] ?? '';
        if (!is_string($comentario)) {
            $this->voltar(
                $livroId,
                'erro',
                'Comentário inválido.'
            );
        }
        $comentario = trim($comentario);
        if (mb_strlen($comentario) > 1500) {
            $this->voltar(
                $livroId,
                'erro',
                'O comentário pode ter até 1500 caracteres.'
            );
        }
        AvaliacaoLivro::salvar(
            $usuarioId,
            $livroId,
            (int) $nota,
            $comentario === '' ? null : $comentario
        );
        $this->voltar(
            $livroId,
            'sucesso',
            'Sua avaliação foi salva com sucesso!'
        );
    }

    private function usuarioAutenticado(): int{
        if (empty($_SESSION['usuario_id'])) {
            header('Location: ' . url('auth/login'));
            exit;
        }
        return (int) $_SESSION['usuario_id'];
    }

    private function validarLivroId(string $id): int{
        if (!ctype_digit($id) || (int) $id < 1) {
            http_response_code(404);
            exit('Livro inválido.');
        }
        return (int) $id;
    }

    private function voltar(
        int $livroId,
        string $tipo,
        string $mensagem
    ): void {
        $_SESSION['avaliacao_flash'] = [
            'tipo' => $tipo,
            'mensagem' => $mensagem
        ];
        header('Location: ' . url(
            'avaliacao/livro/' . $livroId
        ));
        exit;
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