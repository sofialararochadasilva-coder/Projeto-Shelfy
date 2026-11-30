<div class="container py-5 shelfy-leituras">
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
        <div class="row g-4 shelfy-leituras-lista">
            <?php foreach ($livros as $livro): ?>
                <div class="col-12 col-xl-6">
                    <div class="card h-100 shelfy-leitura-card">
                        <div class="card-body shelfy-corpo-livro">
                            <div class="shelfy-mini-capa">
                                <span>✦</span>
                                <strong>
                                    <?= e($livro['titulo']) ?>
                                </strong>
                                <small>
                                    <?= e($livro['autor']) ?>
                                </small>
                            </div>
                            <div class="shelfy-info-livro">
                                <h3 class="card-title">
                                    <?= e($livro['titulo']) ?>
                                </h3>
                                <p class="text-muted">
                                    <?= e($livro['autor']) ?>
                                </p>
                                <span class="badge btn-shelfy">
                                    Concluído
                                </span>
                                <p class="mt-3 mb-1">
                                    Progresso: 100%
                                </p>
                                <div class="progress">
                                    <div class="progress-bar shelfy-barra-concluida"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>    
            <?php endforeach; ?>
        </div>    
    <?php endif; ?>
    <a href="<?= e(url('estante/index')) ?>"
       class="btn btn-outline-shelfy mt-4">
        Voltar à minha estante
    </a>
</div>