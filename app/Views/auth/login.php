<div class="container py-5" style="max-width: 500px;">
    <h1 class="text-center mb-3">
        Bem-vindo ao Shelfy!
    </h1>

    <p class="text-center text-muted mb-4">
        Sua próxima aventura literária começa aqui.
    </p>

    <?php if (!empty($erro)): ?>
        <div class="alert alert-danger">
            <?= e($erro) ?>
        </div>
    <?php endif; ?>

    <form method="POST"
          action="<?= e(url('auth/authenticate')) ?>">

        <input type="hidden"
               name="csrf"
               value="<?= e($csrf) ?>">

        <div class="mb-3">
            <label for="email" class="form-label">
                E-mail
            </label>

            <input
                type="email"
                id="email"
                name="email"
                class="form-control"
                value="<?= e($email) ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">
                Senha
            </label>

            <input
                type="password"
                id="password"
                name="password"
                class="form-control"
                required
            >
        </div>

        <button type="submit"
                class="btn btn-success w-100">
            Entrar no Shelfy
        </button>
    </form>

    <p class="text-center mt-4">
        Ainda não tem uma conta?

        <a href="<?= e(url('user/create')) ?>">
            Cadastre-se
        </a>
    </p>
</div>