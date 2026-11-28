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
            <?php
                $posicao = (int) ($leitura['posicao_texto'] ?? 0);
                $concluido = $leitura['status'] === 'concluido';
                $percentual = $concluido
                    ? 100
                    : min(99, max(0, (int) round($posicao / 100)));
            ?>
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
                                    <?= $concluido
                                        ? 'Leitura concluída'
                                        : 'Posição no texto' ?>:
                                    <?= $percentual ?>%
                                </p>
                                <div class="progress">
                                    <div class="progress-bar bg-success"
                                      style="width: <?= $percentual ?>%">
                                    </div>
                                </div>
                            </div>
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
    <a href="<?= e(url('estatisticas/index')) ?>"
    class="btn btn-success mt-4 ms-2">
        Ver minhas estatísticas
    </a>
</div>