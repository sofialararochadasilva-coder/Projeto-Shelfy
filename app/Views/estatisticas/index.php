<?php
// Converte segundos para horas, minutos e segundos.
$formatarTempo = function (int $segundos): string {
    $horas = intdiv($segundos, 3600);
    $minutos = intdiv($segundos % 3600, 60);
    $seg = $segundos % 60;

    return sprintf(
        '%02d:%02d:%02d',
        $horas,
        $minutos,
        $seg
    );
};
?>
<div class="container py-5">
    <h1 class="mb-3">
        <?= e($title) ?>
    </h1>
    <p class="text-muted mb-4">
        Acompanhe sua jornada de leitura no Shelfy.
    </p>
    <!-- Indicadores principais -->
    <div class="row g-3 mb-5">
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <p class="text-muted">Tempo total</p>
                    <h3>
                        <?= $formatarTempo(
                            $resumo['total_segundos']
                        ) ?>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <p class="text-muted">Livros iniciados</p>
                    <h3>
                        <?= (int) $resumo['iniciados'] ?>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <p class="text-muted">Livros concluídos</p>
                    <h3>
                        <?= (int) $resumo['concluidos'] ?>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <p class="text-muted">Dias com leitura</p>
                    <h3>
                        <?= (int) $resumo['dias_ativos'] ?>
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Tempo por livro -->
    <h2 class="mb-3">Tempo por livro</h2>

    <?php if (empty($tempos)): ?>
        <div class="alert alert-info">
            Você ainda não iniciou nenhuma leitura.
        </div>
    <?php else: ?>
        <div class="card shadow-sm">
            <div class="card-body">
                <?php foreach ($tempos as $livro): ?>
                    <div class="border-bottom py-3">
                        <h5>
                            <?= e($livro['titulo']) ?>
                        </h5>
                        <p class="mb-0 text-muted">
                            Tempo registrado:
                            <strong>
                                <?= $formatarTempo(
                                    (int) $livro['total_segundos']
                                ) ?>
                            </strong>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
    <a href="<?= e(url('estante/index')) ?>"
       class="btn btn-outline-success mt-4">
        Voltar à minha estante
    </a>
</div>