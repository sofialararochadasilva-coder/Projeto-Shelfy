<div class="container py-5">

    <h1 class="mb-3">
        <?= e($title) ?>
    </h1>

    <p class="text-muted mb-4">
        Explore os livros disponíveis no Shelfy!
    </p>

    <?php if (empty($livros)): ?>
        <div class="alert alert-info">
            Nenhum livro cadastrado ainda.
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($livros as $livro): ?>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">
                                <?= e($livro['titulo']) ?>
                            </h5>
                            <h6 class="card-subtitle mb-3 text-muted">
                                <?= e($livro['autor']) ?>
                            </h6>
                            <p class="card-text">
                                <?= e($livro['sinopse']) ?>
                            </p>
                            <span class="badge bg-success">
                                <?= e($livro['genero']) ?>
                            </span>
                            <div class="mt-3">
                                <a href="<?= e(url('livro/ler/' . (int) $livro['id_livro'])) ?>" class="btn btn-success btn-sm"> Ler livro </a>
                            </div>
                            <?php if (!empty($_SESSION['usuario_id'])): ?>
                                <form method="POST" action="<?= e(url('estante/adicionar/' . (int) $livro['id_livro'])) ?>"
                                    class="mt-2">
                                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                    <button type="submit" class="btn btn-outline-success btn-sm">
                                        Adicionar à minha estante
                                    </button>
                                </form>
                            <?php endif; ?>
                            <?php if (($_SESSION['usuario_tipo'] ?? '') === 'admin'): ?>
                                <div class="mt-3">
                                    <a class="btn btn-outline-danger btn-sm" href="<?= e(url( 'livro/confirmDelete/' . (int) $livro['id_livro'])) ?>">
                                        Excluir livro
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>