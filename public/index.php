<?php
declare(strict_types=1);

// Inicia a sessão
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Define o caminho base do projeto
$base = dirname(dirname($_SERVER['SCRIPT_NAME']));

define(
    'BASE_URL',
    rtrim(str_replace('\\', '/', $base), '/')
);

// Carrega automaticamente as classes
spl_autoload_register(function (string $class) {
    $file = __DIR__ . '/../app/'
        . str_replace(['App\\', '\\'], ['', '/'], $class)
        . '.php';

    if (is_file($file)) {
        require $file;
    }
});

// Carrega funções auxiliares
require __DIR__ . '/../app/helpers.php';

// Interpreta a URL
$url = explode(
    '/',
    trim($_GET['url'] ?? 'auth/login', '/')
);

$controller = 'App\\Controllers\\'
    . ucfirst($url[0]) . 'Controller';

$method = $url[1] ?? 'index';

$params = array_slice($url, 2);

// Verifica se Controller e método existem
if (
    !class_exists($controller) ||
    !method_exists($controller, $method)
) {
    http_response_code(404);
    exit('Página não encontrada');
}

// Executa o método solicitado
(new $controller())->$method(...$params);