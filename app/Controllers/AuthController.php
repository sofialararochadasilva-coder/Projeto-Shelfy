<?php
    namespace App\Controllers;
    use App\Models\User;
    use App\Models\QuestionarioHabitos;

    class AuthController {
        // Exibe o formulário de login
        public function login(): void{
            $this->render('auth/login', [
                'title' => 'Entrar no Shelfy',
                'erro' => '',
                'email' => '',
                'csrf' => $this->csrfToken(),
            ]);
        }

        // Verifica o e-mail e a senha
        public function authenticate(): void {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST'){
                http_response_code(405);
                exit('Método não permitido');
            }

            $token = $_POST['csrf'] ?? '';

            if (
                !is_string($token) ||
                !hash_equals($this->csrfToken(), $token)
            ) {
                http_response_code(403);
                exit('Token inválido');
            }

            $email = $_POST['email'] ?? '';
            $senha = $_POST['password'] ?? '';

            if (!is_string($email) || !is_string($senha)){
                http_response_code(400);
                exit('Dados inválidos');
            }

            $email = trim($email);

            // Busca o usuário no banco
            $usuario = User::findByEmail($email);

            // Verifica a senha armazenada como hash
            if (
                !$usuario ||
                !password_verify($senha, $usuario['senha_hash']))
            {
                http_response_code(401);

                $this->render('auth/login', [
                    'title' => 'Entrar no Shelfy',
                    'erro' => 'E-mail ou senha incorretos.',
                    'email' => $email,
                    'csrf' => $this->csrfToken(),
                ]);

                return;
            }

            // Renova o identificador da sessão
            session_regenerate_id(true);

            // Guarda os dados do usuário autenticado
            $_SESSION['usuario_id'] = $usuario['id_usuario'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_tipo'] = $usuario['tipo'];
            $_SESSION['usuario_foto'] = $usuario['foto_perfil'] ?? null;


            // Verifica se o usuário já respondeu ao questionário inicial.
            $questionario = QuestionarioHabitos::buscar(
                (int) $usuario['id_usuario'],
                'inicial'
            );
            if (!$questionario) {
                // Primeiro acesso ou questionário pendente.
                header('Location: ' . url('questionario/index/inicial'));
            } else {
                // Usuário que já respondeu.
                header('Location: ' . url('home/index'));
            }
            exit;
        }

        // Página protegida

        public function painel(): void{
            if (empty($_SESSION['usuario_id'])) {
                header('Location: ' . url('auth/login'));
                exit;
            }

            header('Location: ' . url('home/index'));
            exit;
        }

        // Encerra a sessão
        public function logout(): void
        {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                exit('Método não permitido');
            }

            $token = $_POST['csrf'] ?? '';

            if (
                !is_string($token) ||
                !hash_equals($this->csrfToken(), $token)
            ) {
                http_response_code(403);
                exit('Token inválido');
            }

            $_SESSION = [];
            session_regenerate_id(true);

            header('Location: ' . url('auth/login'));
            exit;
        }

        private function csrfToken(): string
        {
            return $_SESSION['csrf']
                ??= bin2hex(random_bytes(32));
        }

        // Carrega a View dentro do layout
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
            $layout = $view === 'auth/login'? 'auth': 'main';
            echo $renderFile($base . 'layouts/' . $layout . '.php', $vars);
        }
    }
?>