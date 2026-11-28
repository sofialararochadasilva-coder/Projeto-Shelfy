<?php
namespace App\Controllers;

use App\Models\QuestionarioHabitos;

class QuestionarioController{
    public function index(
        string $etapa = 'inicial'
    ): void {
        if (empty($_SESSION['usuario_id'])) {
            header('Location: ' . url('auth/login'));
            exit;
        }

        if (!in_array($etapa, ['inicial', 'final'], true)) {
            http_response_code(404);
            exit('Etapa inválida.');
        }
        $usuarioId = (int) $_SESSION['usuario_id'];

        // Exige o inicial antes do final.
        if (
            $etapa === 'final' &&
            !QuestionarioHabitos::buscar($usuarioId, 'inicial')
        ) {
            header('Location: ' . url(
                'questionario/index/inicial'
            ));
            exit;
        }

        $registro = QuestionarioHabitos::buscar(
            $usuarioId,
            $etapa
        );
        $_SESSION['csrf'] ??= bin2hex(random_bytes(32));

        $this->render('questionario/form', [
            'title' => 'Questionário de hábitos',
            'etapa' => $etapa,
            'registro' => $registro,
            'csrf' => $_SESSION['csrf'],
            'errors' => [],
            'old' => []
        ]);
    }

    public function salvar(string $etapa = ''): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }

        if (empty($_SESSION['usuario_id'])) {
            header('Location: ' . url('auth/login'));
            exit;
        }

        if (!in_array($etapa, ['inicial', 'final'], true)) {
            http_response_code(400);
            exit('Etapa inválida.');
        }

        // Proteção CSRF.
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

        if (
            $etapa === 'final' &&
            !QuestionarioHabitos::buscar($usuarioId, 'inicial')
        ) {
            http_response_code(403);
            exit('Responda primeiro à etapa inicial.');
        }

        // Impede responder novamente à mesma etapa.
        if (QuestionarioHabitos::buscar($usuarioId, $etapa)) {
            header('Location: ' . url(
                'questionario/index/' . $etapa
            ));
            exit;
        }

        // Campos numéricos e seus limites.
        $limites = [
            'dias_leitura_semana' => [0, 7],
            'minutos_leitura_dia' => [0, 1440],
            'dificuldade_concentracao' => [1, 5],
            'motivacao_leitura' => [1, 5],
            'minutos_redes_sociais' => [0, 1440]
        ];

        $dados = [];
        $errors = [];

        foreach ($limites as $campo => $limite) {
            $valor = $_POST[$campo] ?? null;
            if (!is_string($valor)) {
                $errors[$campo] = 'Informe um valor válido.';
                continue;
            }
            $numero = filter_var(
                $valor,
                FILTER_VALIDATE_INT,
                [
                    'options' => [
                        'min_range' => $limite[0],
                        'max_range' => $limite[1]
                    ]
                ]
            );
            if ($numero === false) {
                $errors[$campo] = 'Valor fora do intervalo permitido.';
                continue;
            }
            $dados[$campo] = $numero;
        }

        // Campo opcional.
        $genero = $_POST['genero_preferido'] ?? '';

        if (
            !is_string($genero) ||
            mb_strlen(trim($genero)) > 80
        ) {
            $errors['genero_preferido'] =
                'Informe um gênero com até 80 caracteres.';
        } else {
            $dados['genero_preferido'] =
                trim($genero) ?: null;
        }

        // Retorna ao formulário se houver erros.
        if ($errors) {
            http_response_code(422);

            $this->render('questionario/form', [
                'title' => 'Questionário de hábitos',
                'etapa' => $etapa,
                'registro' => null,
                'csrf' => $_SESSION['csrf'],
                'errors' => $errors,
                'old' => $_POST
            ]);

            return;
        }

        // Salva no MySQL.
        QuestionarioHabitos::salvar(
            $usuarioId,
            $etapa,
            $dados
        );

        header('Location: ' . url(
            'questionario/index/' . $etapa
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