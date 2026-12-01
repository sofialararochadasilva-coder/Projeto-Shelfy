<?php
namespace App\Controllers;

use App\Models\User;
use App\Validators\UserValidator;

class UserController
{
    public function index(): void{
        $this->exigirAdmin();
        $this->render('users/index', [
            'title' => 'Usuários',
            'users' => User::all(),
        ]);
    }
    public function show(string $id = ''): void{
        $this->exigirAdmin();
        $user =  User::find((int) $id);
        if (!$user) {
            http_response_code(404);
            exit('Usuário não encontrado');
        }
        $this->render('users/index', [
            'title' => 'Usuário',
            'users' => [$user],
        ]);
    }

    public function create(): void{
        $csrf = $this->csrfToken();

        // Verifica se um cadastro acabou de ser realizado.
        $sucesso = $_SESSION['cadastro_sucesso'] ?? false;
        unset($_SESSION['cadastro_sucesso']);
        $this->render('users/form', [
            'title'   => 'Criar conta no Shelfy',
            'errors'  => [],
            'old'     => [],
            'csrf'    => $csrf,
            'sucesso' => $sucesso,
        ]);
    }

    public function store(): void {
        // Aceita somente requisições POST.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido');
        }

        // Verifica a proteção do formulário.
        $this->checkCsrf();

        // Recebe os dados enviados pelo formulário.
        $input = [
            'name' => is_string($_POST['name'] ?? null)
                ? trim($_POST['name']) : '',

            'email' => is_string($_POST['email'] ?? null)
                ? trim($_POST['email']) : '',

            'password' => $_POST['password'] ?? '',

            'confirm_password' => $_POST['confirm_password'] ?? '',
        ];

        // Valida os dados.
        $validator = new UserValidator();
        $errors = $validator->validate($input);

        // Verifica se o e-mail já existe.
        if (
            !isset($errors['email']) &&
            User::emailExists($input['email'])
        ) {
            $errors['email'] = 'Este e-mail já está cadastrado.';
        }

        // Se houver erros, mostra o formulário novamente.
        if ($errors) {
            http_response_code(422);

            $this->render('users/form', [
                'title' => 'Criar conta no Shelfy',
                'errors' => $errors,
                'old' => [
                    'name' => $input['name'],
                    'email' => $input['email'],
                ],
                'csrf' => $this->csrfToken(),
                'sucesso' => false,
            ]);

            return;
        }


        // Cadastra o usuário e recebe seu ID.
        $novoId = User::create(
            $input['name'],
            $input['email'],
            $input['password']
        );

        // Inicia a sessão do novo usuário.
        session_regenerate_id(true);

        $_SESSION['usuario_id'] = $novoId;
        $_SESSION['usuario_nome'] = $input['name'];
        $_SESSION['usuario_tipo'] = 'leitor';
        $_SESSION['usuario_foto'] = null;

        // Renova o token de segurança.
        $_SESSION['csrf'] = bin2hex(random_bytes(32));

        // Abre a página inicial.
        header('Location: ' . url('questionario/index/inicial'));
        exit;

    }

    private function csrfToken(): string
    {
        session_status() === PHP_SESSION_NONE && session_start();
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    private function checkCsrf(): void
    {
        session_status() === PHP_SESSION_NONE && session_start();
        if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
            http_response_code(403);
            exit('Token inválido');
        }
    }

    private function render(string $view, array $data = []): void
    {
        $base = __DIR__ . '/../Views/';

        $renderFile = static function (string $__file, array $__data): string {
            extract($__data, EXTR_SKIP);
            ob_start();
            require $__file;
            return ob_get_clean();
        };

        $content = $renderFile($base . $view . '.php', $data);
        $vars = $data + ['content' => $content];
        $layout = $view === 'users/form'? 'auth' : 'main';
        echo $renderFile($base . 'layouts/' . $layout . '.php', $vars);
    }

    private function exigirAdmin(): void{
        if (empty($_SESSION['usuario_id'])) {
            header('Location: ' . url('auth/login'));
            exit;
        }

        if (($_SESSION['usuario_tipo'] ?? '') !== 'admin') {
            http_response_code(403);
            exit('Acesso restrito aos administradores.');
        }
    }
}