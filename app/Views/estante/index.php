<div class="container py-5 shelfy-leituras">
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

        <div class="row g-4 shelfy-leituras-lista">
            <?php foreach ($leituras as $leitura): ?>
                <?php
                    $posicao = (int) ($leitura['posicao_texto'] ?? 0);
                    $concluido = $leitura['status'] === 'concluido';
                    $percentual = $concluido ? 100 : min(99, max(0, (int) round($posicao / 100)));?>
                    <div class="col-12 col-xl-6">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <div class="card-body shelfy-corpo-livro">
                                    <div class="shelfy-mini-capa">
                                        <span>✦</span>
                                        <strong>
                                            <?= e($leitura['titulo']) ?>
                                        </strong>
                                        <small>
                                            <?= e($leitura['autor']) ?>
                                        </small>
                                    </div>
                                    <div class="shelfy-info-livro">
                                        <h3 class="card-title">
                                            <?= e($leitura['titulo']) ?>
                                        </h3>

                                        <p class="text-muted">
                                            <?= e($leitura['autor']) ?>
                                        </p>

                                        <span class="badge bg-success">
                                            <?= $concluido
                                                ? 'Concluído'
                                                : 'Em andamento' ?>
                                        </span>

                                        <p class="mt-3 mb-1">
                                            Progresso: <?= $percentual ?>%
                                        </p>

                                        <div class="progress">
                                            <div class="progress-bar"
                                                style="width: <?= $percentual ?>%">
                                            </div>
                                        </div>

                                        <a href="<?= e(url('livro/ler/' . $leitura['id_livro'])) ?>" class="btn btn-shelfy mt-3">
                                            <?= $concluido ? 'Ler novamente' : 'Continuar lendo' ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div> 
                    </div>       
            <?php endforeach; ?> 
        </div>       
    <?php endif; ?>

    <a href="<?= e(url('livro/index')) ?>"
       class="btn btn-outline-shelfy mt-4">
        Explorar biblioteca
    </a>
    <a href="<?= e(url('estatisticas/index')) ?>"
    class="btn btn-shelfy mt-4 ms-2">
        Ver minhas estatísticas
    </a>
</div>