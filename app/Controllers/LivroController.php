<?php
    namespace App\Controllers;

    use App\Models\Livro;
    use App\Models\Leitura;
    use App\Models\SessaoLeitura;

    Class LivroController {
        // Exibe todos os livros cadastrados
        public function index(): void{
            // Recebe o texto pesquisado.
            $busca = $_GET['busca'] ?? '';

            // Recebe o gênero selecionado.
            $genero = $_GET['genero'] ?? '';

            // Garante que os parâmetros sejam textos.
            $busca = is_string($busca)
                ? trim($busca)
                : '';
            $genero = is_string($genero)
                ? trim($genero)
                : '';

            // Limita o tamanho dos filtros.
            $busca = mb_substr($busca, 0, 100);
            $genero = mb_substr($genero, 0, 100);
            // Pesquisa os livros no MySQL.
            $livros = Livro::filtrar($busca, $genero);
            // Recupera os gêneros disponíveis.
            $generos = Livro::generosDisponiveis();
            // Mantém a proteção dos formulários existentes.
            $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
            // Envia as informações para a View.
            $this->render('livros/index', [
                'title' => 'Biblioteca Shelfy',
                'livros' => $livros,
                'generos' => $generos,
                'busca' => $busca,
                'generoSelecionado' => $genero,
                'csrf' => $_SESSION['csrf']
            ]);
        }
        public function create(): void {
            // Verifica se o usuário está autenticado.
            if (empty($_SESSION['usuario_id'])) {
                header('Location: ' . url('auth/login'));
                exit;
            }

            // Verifica se o usuário é administrador.
            if (($_SESSION['usuario_tipo'] ?? '') !== 'admin') {
                http_response_code(403);
                exit('Acesso permitido apenas para administradores.');
            }
            // Cria um token de proteção para o formulário.
            if (empty($_SESSION['csrf'])) {
                $_SESSION['csrf'] = bin2hex(random_bytes(32));
            }

            // Carrega o formulário com o token.
            $this->render('livros/form', [
                'title' => 'Cadastrar novo livro',
                'csrf' => $_SESSION['csrf']
            ]);
        }

        public function store(): void
        {
            // 1. Aceita apenas requisições POST
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                exit('Método não permitido.');
            }

            // 2. Verifica se o usuário está autenticado
            if (empty($_SESSION['usuario_id'])) {
                header('Location: ' . url('auth/login'));
                exit;
            }

            // 3. Verifica a permissão de administrador
            if (($_SESSION['usuario_tipo'] ?? '') !== 'admin') {
                http_response_code(403);
                exit('Acesso negado.');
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

            // 5. Recebe os dados do formulário
            $campos = [
                'titulo', 'autor', 'genero',
                'sinopse', 'texto_livro', 'capa_url'
            ];

            $dados = [];

            foreach ($campos as $campo) {
                $valor = $_POST[$campo] ?? '';

                $dados[$campo] = is_string($valor)
                    ? trim($valor)
                    : '';
            }

            // 6. Valida os campos obrigatórios
            $erros = [];

            foreach ([
                'titulo', 'autor', 'genero',
                'sinopse', 'texto_livro'
            ] as $campo) {
                if ($dados[$campo] === '') {
                    $erros[] = "O campo $campo é obrigatório.";
                }
            }

            if (mb_strlen($dados['titulo']) > 200) {
                $erros[] = 'O título é muito longo.';
            }

            if (mb_strlen($dados['autor']) > 150) {
                $erros[] = 'O nome do autor é muito longo.';
            }

            $generos = [
                'Romance', 'Fantasia', 'Conto',
                'Ficção', 'Poesia', 'Outros'
            ];

            if (
                $dados['genero'] !== '' &&
                !in_array($dados['genero'], $generos, true)
            ) {
                $erros[] = 'Selecione um gênero válido.';
            }

            if ($dados['capa_url'] !== '') {
                $urlValida = filter_var(
                    $dados['capa_url'],
                    FILTER_VALIDATE_URL
                );

                $esquema = strtolower(
                    (string) parse_url($dados['capa_url'], PHP_URL_SCHEME)
                );

                if (
                    mb_strlen($dados['capa_url']) > 255 ||
                    !$urlValida ||
                    !in_array($esquema, ['http', 'https'], true)
                ) {
                    $erros[] = 'Informe uma URL de capa válida.';
                }
            }

            // 7. Se houver erros, retorna ao formulário
            if (!empty($erros)) {
                http_response_code(422);

                $this->render('livros/form', [
                    'title' => 'Cadastrar novo livro',
                    'csrf' => $tokenSessao,
                    'errors' => $erros,
                    'old' => $dados
                ]);

                return;
            }

            // 8. Salva o livro no banco
            Livro::create(
                $dados['titulo'],
                $dados['autor'],
                $dados['genero'],
                $dados['sinopse'],
                $dados['texto_livro'],
                $dados['capa_url'] !== ''
                    ? $dados['capa_url']
                    : null
            );

            // 9. Retorna à biblioteca
            header('Location: ' . url('livro/index'));
            exit;
        }

        public function edit(string $id = ''): void
        {
            // Verifica se o usuário está autenticado
            if (empty($_SESSION['usuario_id'])) {
                header('Location: ' . url('auth/login'));
                exit;
            }

            // Verifica se o usuário é administrador
            if (($_SESSION['usuario_tipo'] ?? '') !== 'admin') {
                http_response_code(403);
                exit('Acesso negado.');
            }

            // Verifica se o identificador é válido
            if (!ctype_digit($id) || (int) $id < 1) {
                http_response_code(400);
                exit('ID inválido.');
            }

            // Busca as informações do livro no MySQL
            $livro = Livro::find((int) $id);

            // Verifica se o livro existe
            if (!$livro) {
                http_response_code(404);
                exit('Livro não encontrado.');
            }

            // Prepara o token CSRF
            if (empty($_SESSION['csrf'])) {
                $_SESSION['csrf'] = bin2hex(random_bytes(32));
            }

            // Envia os dados para a View
            $this->render('livros/form', [
                'title' => 'Editar livro',
                'livro' => $livro,
                'csrf' => $_SESSION['csrf'],
                'errors' => []
            ]);
        }


        public function update(string $id = ''): void {
            // 1. Verifica se a requisição é POST
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                exit('Método não permitido.');
            }

            // 2. Confere a autenticação
            if (empty($_SESSION['usuario_id'])) {
                header('Location: ' . url('auth/login'));
                exit;
            }

            // 3. Somente administradores podem editar
            if (($_SESSION['usuario_tipo'] ?? '') !== 'admin') {
                http_response_code(403);
                exit('Acesso negado.');
            }

            // 4. Verifica o identificador do livro
            if (!ctype_digit($id) || (int) $id < 1) {
                http_response_code(400);
                exit('ID inválido.');
            }

            $livro = Livro::find((int) $id);

            if (!$livro) {
                http_response_code(404);
                exit('Livro não encontrado.');
            }

            // 5. Verifica o token CSRF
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

            // 6. Recebe os dados enviados pelo formulário
            $campos = [
                'titulo', 'autor', 'genero',
                'sinopse', 'texto_livro', 'capa_url'
            ];

            $dados = [];

            foreach ($campos as $campo) {
                $valor = $_POST[$campo] ?? '';

                $dados[$campo] = is_string($valor)
                    ? trim($valor)
                    : '';
            }

            // 7. Valida os campos
            $erros = [];
            $ehPdf = !empty($livro['pdf_arquivo']);
            // Os campos básicos são obrigatórios para todos.
            foreach (['titulo', 'autor', 'genero', 'sinopse'] as $campo) {
                if ($dados[$campo] === '') {
                    $erros[] = "O campo $campo é obrigatório.";
                }
            }

            // Somente livros tradicionais precisam de texto.
            if (!$ehPdf && $dados['texto_livro'] === '') {
                $erros[] = 'O conteúdo do livro é obrigatório.';
            }

            // Se for PDF, preserva o texto que já estava salvo.
            if ($ehPdf) {
                $dados['texto_livro'] = $livro['texto_livro'] ?? '';
            }

            if (mb_strlen($dados['titulo']) > 200) {
                $erros[] = 'O título é muito longo.';
            }

            if (mb_strlen($dados['autor']) > 150) {
                $erros[] = 'O nome do autor é muito longo.';
            }

            $generos = [
                'Romance', 'Fantasia', 'Conto',
                'Ficção', 'Poesia', 'Sociológico', 'Filosófico', 'Outros'
            ];

            if (
                $dados['genero'] !== '' &&
                !in_array($dados['genero'], $generos, true)
            ) {
                $erros[] = 'Selecione um gênero válido.';
            }

            if ($dados['capa_url'] !== '') {
                $urlValida = filter_var(
                    $dados['capa_url'],
                    FILTER_VALIDATE_URL
                );

                $esquema = strtolower(
                    (string) parse_url($dados['capa_url'], PHP_URL_SCHEME)
                );

                if (
                    mb_strlen($dados['capa_url']) > 255 ||
                    !$urlValida ||
                    !in_array($esquema, ['http', 'https'], true)
                ) {
                    $erros[] = 'Informe uma URL de capa válida.';
                }
            }

            // 8. Se houver erros, volta ao formulário
            if ($erros) {
                http_response_code(422);

                $this->render('livros/form', [
                    'title' => 'Editar livro',
                    'livro' => $livro,
                    'old' => $dados,
                    'errors' => $erros,
                    'csrf' => $tokenSessao
                ]);

                return;
            }

            // 9. Atualiza o livro no MySQL
            Livro::update(
                (int) $id,
                $dados['titulo'],
                $dados['autor'],
                $dados['genero'],
                $dados['sinopse'],
                $dados['texto_livro'],
                $dados['capa_url'] !== ''
                    ? $dados['capa_url']
                    : null
            );

            // 10. Retorna à biblioteca
            header('Location: ' . url('livro/index'));
            exit;
        }

        // Mostra a página de confirmação
        public function confirmDelete(string $id = ''): void {
            if (empty($_SESSION['usuario_id'])) {
                header('Location: ' . url('auth/login'));
                exit;
            }

            if (($_SESSION['usuario_tipo'] ?? '') !== 'admin') {
                http_response_code(403);
                exit('Acesso negado.');
            }

            if (!ctype_digit($id) || (int) $id < 1) {
                http_response_code(400);
                exit('ID inválido.');
            }

            $livro = Livro::find((int) $id);

            if (!$livro) {
                http_response_code(404);
                exit('Livro não encontrado.');
            }

            $_SESSION['csrf'] ??= bin2hex(random_bytes(32));

            $this->render('livros/confirm_delete', [
                'title' => 'Excluir livro',
                'livro' => $livro,
                'csrf' => $_SESSION['csrf']
            ]);
        }

        // Exclui o livro do MySQL
        public function destroy(string $id = ''): void {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                exit('Método não permitido.');
            }

            if (empty($_SESSION['usuario_id'])) {
                header('Location: ' . url('auth/login'));
                exit;
            }

            if (($_SESSION['usuario_tipo'] ?? '') !== 'admin') {
                http_response_code(403);
                exit('Acesso negado.');
            }

            if (!ctype_digit($id) || (int) $id < 1) {
                http_response_code(400);
                exit('ID inválido.');
            }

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

            if (!Livro::delete((int) $id)) {
                http_response_code(404);
                exit('Livro não encontrado.');
            }

            header('Location: ' . url('livro/index'));
            exit;
        }



        public function ler(string $id = ''): void{
            // 1. Verifica se o usuário está conectado.
            if (empty($_SESSION['usuario_id'])) {
                header('Location: ' . url('auth/login'));
                exit;
            }

            // 2. Verifica se o ID do livro é válido.
            if (!ctype_digit($id) || (int) $id < 1) {
                http_response_code(400);
                exit('ID do livro inválido.');
            }

            // 3. Busca o livro no banco de dados.
            $livro = Livro::find((int) $id);

            if (!$livro) {
                http_response_code(404);
                exit('Livro não encontrado.');
            }

            // 4. Se for um PDF, abre o leitor de PDF.
            if (!empty($livro['pdf_arquivo'])) {
                header('Location: ' . url('pdf/ler/' . (int) $id));
                exit;
            }

            // 5. Se não for PDF, continua no leitor de texto.
            $usuarioId = (int) $_SESSION['usuario_id'];

            // Busca a posição de leitura salva.
            $leitura = Leitura::buscarPorUsuarioLivro(
                $usuarioId,
                (int) $id
            );

            // Recupera o tempo de leitura.
            $tempoTotal = $leitura
                ? SessaoLeitura::tempoTotal($usuarioId, (int) $id)
                : 0;

            // Cria o token de segurança.
            $_SESSION['csrf'] ??= bin2hex(random_bytes(32));

            // Abre a página de leitura tradicional.
            $this->render('livros/ler', [
                'title' => $livro['titulo'],
                'livro' => $livro,
                'leitura' => $leitura,
                'tempoTotal' => $tempoTotal,
                'csrf' => $_SESSION['csrf']
            ]);
        }

        // Carrega uma View dentro do layout principal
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
?>