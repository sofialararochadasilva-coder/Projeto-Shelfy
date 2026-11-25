<div class="container py-5">

    <h1>Excluir livro</h1>

    <div class="alert alert-warning">
        <strong>Atenção!</strong>
        <p class="mb-0">
            Você deseja realmente excluir o livro
            <strong><?= e($livro['titulo']) ?></strong>?
        </p>
        <p class="mt-2 mb-0">
            Essa ação também poderá excluir
            os registros de leitura relacionados
            ao livro e não poderá ser desfeita.
        </p>
    </div>

    <form method="POST" action="<?= e(url('livro/destroy/' . (int) $livro['id_livro'] )) ?>">

        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

        <button type="submit" class="btn btn-danger">
            Sim, excluir livro
        </button>

        <a href="<?= e(url('livro/index')) ?>"
           class="btn btn-secondary">
            Cancelar
        </a>
    </form>

</div>