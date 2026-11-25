<div class="container py-5" style="max-width: 850px;">

    <a href="<?= e(url('livro/index')) ?>"
       class="btn btn-outline-secondary mb-4">
        Voltar à biblioteca
    </a>

    <div class="text-center mb-5">
        <h1><?= e($livro['titulo']) ?></h1>
        <p class="text-muted">
            <?= e($livro['autor']) ?>
        </p>
        <span class="badge bg-success">
            <?= e($livro['genero']) ?>
        </span>
    </div>

    <article class="card shadow-sm">
        <div class="card-body p-4 p-md-5">
            <div style="
                font-family: Georgia, serif;
                font-size: 19px;
                line-height: 1.9;
                white-space: pre-wrap;
            "><?= e($livro['texto_livro']) ?></div>
        </div>
    </article>
</div>