<section class="shelfy-auth-card">

    <h1 class="mb-3">
        <?= e($title) ?>
    </h1>

    <p class="text-muted">
        Crie sua conta para começar sua jornada literária.
    </p>

    <?php if (!empty($sucesso)): ?>
        <div class="alert alert-success">
            Conta criada com sucesso!
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= e(url('user/store')) ?>">

        <input type="hidden" name="csrf"
               value="<?= e($csrf) ?>">

        <div class="mb-3">
            <label for="name" class="form-label">Nome</label>

            <input type="text" class="form-control"
                   id="name" name="name"
                   maxlength="100" required
                   value="<?= e($old['name'] ?? '') ?>">

            <?php if (isset($errors['name'])): ?>
                <p class="text-danger">
                    <?= e($errors['name']) ?>
                </p>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>

            <input type="email" class="form-control"
                   id="email" name="email"
                   maxlength="150" required
                   value="<?= e($old['email'] ?? '') ?>">

            <?php if (isset($errors['email'])): ?>
                <p class="text-danger">
                    <?= e($errors['email']) ?>
                </p>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">
                Senha
            </label>
            <input
                type="password"
                class="form-control"
                id="password"
                name="password"
                minlength="8"
                required
            >
        </div>

        <div class="mb-3">
            <label for="confirm_password" class="form-label">
                Confirmar senha
            </label>

            <input type="password" class="form-control"
                   id="confirm_password"
                   name="confirm_password" required>

            <?php if (isset($errors['confirm_password'])): ?>
                <p class="text-danger">
                    <?= e($errors['confirm_password']) ?>
                </p>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-shelfy w-100">
            Criar minha conta
        </button>
    </form>
    <p class="text-center mt-4 mb-0">
        Já tem uma conta?
        <a href="<?= e(url('auth/login')) ?>" class="shelfy-auth-link">
            Entrar no Shelfy
        </a>
    </p>
</section>
