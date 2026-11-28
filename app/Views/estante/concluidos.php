<div class="container py-5">
    <h1 class="mb-3">
        Livros concluídos
    </h1>
    <p class="text-muted mb-4">
        Conheça as obras que você já terminou.
    </p>
    <?php if (empty($livros)): ?>
        <div class="alert alert-info">
            Você ainda não concluiu nenhuma leitura.
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($livros as $livro): ?>
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">
                                <?= e($livro['titulo']) ?>
                            </h5>
                            <p class="text-muted">
                                <?= e($livro['autor']) ?>
                            </p>
                            <span class="badge bg-success">
                                Concluído
                            </span>
                            <div class="progress mt-3">
                                <div
                                    class="progress-bar bg-success"
                                    style="width: 100%">
                                </div>
                            </div>
                            <p class="mt-2">
                                Leitura finalizada!
                            </p>
                            <a
                                href="<?= e(url(
                                    'livro/ler/' . (int) $livro['id_livro']
                                )) ?>"
                                class="btn btn-outline-success mt-2"
                            >
                                Ler novamente
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <a href="<?= e(url('estante/index')) ?>"
       class="btn btn-outline-success mt-4">
        Voltar à minha estante
    </a>
</div>