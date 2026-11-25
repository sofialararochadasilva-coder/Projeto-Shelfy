<div class="container py-5">

    <h1>Olá, <?= e($nome) ?>!</h1>

    <p>
        Seja bem-vindo à sua biblioteca Shelfy.
    </p>

    <div class="alert alert-success">
        Você está autenticado no sistema!
    </div>

    <form method="POST"
          action="<?= e(url('auth/logout')) ?>">

        <input type="hidden"
               name="csrf"
               value="<?= e($csrf) ?>">

        <button type="submit" class="btn btn-danger">
            Sair da conta
        </button>
    </form>

</div>
