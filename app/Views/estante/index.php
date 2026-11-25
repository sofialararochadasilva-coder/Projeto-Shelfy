<div class="container py-5">

    <h1 class="mb-3">
        Minha estante
    </h1>

    <p class="text-muted mb-4">
        Acompanhe os livros que você começou a ler.
    </p>

    <?php if (empty($leituras)): ?>
        <div class="alert alert-info">
            Sua estante ainda está vazia.
            Explore nossa biblioteca e escolha um livro!
        </div>
    <?php else: ?>

        <div class="row g-4">
            <?php foreach ($leituras as $leitura): ?>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">
                                <?= e($leitura['titulo']) ?>
                            </h5>
                            <p class="text-muted">
                                <?= e($leitura['autor']) ?>
                            </p>
                            <span class="badge bg-success">
                                <?= $leitura['status'] === 'concluido'
                                    ? 'Concluído'
                                    : 'Em andamento' ?>
                            </span>
                            <div class="mt-3">
                                <p class="mb-1">
                                    Progresso:
                                    <?= (int) $leitura['progresso_percentual'] ?>%
                                </p>
                                <div class="progress">
                                    <div class="progress-bar bg-success"
                                         style="width: <?= max(0, min(100, (int) $leitura['progresso_percentual'])) ?>%">
                                    </div>
                                </div>
                            </div>

                            <form method="POST" action="<?= e(url( 'estante/atualizar/' . (int) $leitura['id_livro'])) ?>" class="mt-3">

                                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                <div class="mb-3">
                                    <label class="form-label"
                                        for="progresso-<?= (int) $leitura['id_livro'] ?>">
                                        Atualizar progresso (%)
                                    </label>
                                    <input type="number" class="form-control" id="progresso-<?= (int) $leitura['id_livro'] ?>" name="percentual" min="0" max="100" step="1" value="<?= (int) $leitura['progresso_percentual'] ?>" required>
                                </div>

                                <button type="submit" class="btn btn-outline-success btn-sm">
                                    Salvar progresso
                                </button>

                            </form>

                            <a class="btn btn-success mt-3"
                               href="<?= e(url(
                                   'livro/ler/' . (int) $leitura['id_livro']
                               )) ?>">
                                Continuar lendo
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <a href="<?= e(url('livro/index')) ?>"
       class="btn btn-outline-success mt-4">
        Explorar biblioteca
    </a>
</div>