<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= e($title ?? 'Shelfy') ?></title>
        <!-- Bootstrap -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- Ícones -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

        <!-- CSS do Shelfy -->
        <link rel="stylesheet" href="<?= e(asset('css/estilo.css')) ?>">
    </head>

    <body class="shelfy-auth-body">
        <main class="shelfy-auth-layout">
            <!-- Logo -->
            <a href="<?= e(url('auth/login')) ?>" class="shelfy-auth-brand">
                <span class="shelfy-auth-logo">
                    <i class="bi bi-book"></i>
                </span>
                <strong>shelfy</strong>
            </a>

            <!-- Conteúdo: Login ou Cadastro -->
            <?= $content ?>
            <p class="shelfy-auth-footer">
                Seu reino de leitura começa aqui.
            </p>
        </main>
    </body>
</html>