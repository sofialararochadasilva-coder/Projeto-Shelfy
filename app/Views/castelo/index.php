<?php
function formatarTempoCastelo(int $segundos): string{
    $horas = intdiv($segundos, 3600);
    $minutos = intdiv($segundos % 3600, 60);
    $segundosRestantes = $segundos % 60;

    return sprintf(
        '%02d:%02d:%02d',
        $horas,
        $minutos,
        $segundosRestantes
    );
}
?>

<div class="container py-5">
    <h1>Meu castelo</h1>
    <p class="text-muted">
        Seu reino cresce conforme o tempo de leitura registrado.
    </p>
    <div class="card shadow-sm">
        <div class="card-body">
            <h2>
                Nível <?= (int) $castelo['nivel'] ?>
            </h2>
            <h3><?= e($castelo['nome']) ?></h3>
            <p>
                Tempo acumulado:
                <strong>
                    <?= formatarTempoCastelo(
                        $castelo['tempo_total']
                    ) ?>
                </strong>
            </p>
            <!-- Imagem do castelo atual -->
            <div class="shelfy-castelo-visual">
                <img src="<?= e(asset('img/castelos/' . $castelo['visual'] . '.png')) ?>" alt="<?= e($castelo['nome']) ?>" class="shelfy-castelo-img">
            </div>
            <div class="progress mb-3">
                <div
                    class="progress-bar bg-success"
                    style="width: <?= (int) $castelo['progresso'] ?>%">
                </div>
            </div>
            <p>
                Progresso do nível:
                <?= (int) $castelo['progresso'] ?>%
            </p>
            <?php if ($castelo['proximo_nome'] !== null): ?>
                <p>
                    Próxima construção:
                    <strong>
                        <?= e($castelo['proximo_nome']) ?>
                    </strong>
                </p>
                <p>
                    Tempo restante:
                    <?= formatarTempoCastelo(
                        $castelo['faltam_segundos']
                    ) ?>
                </p>
            <?php else: ?>
                <p class="bnt_shelfy">
                    Você alcançou o nível máximo!
                </p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Conquistas do reino -->
<section class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 mb-0">
            Conquistas do reino
        </h2>
        <?php
            $totalConquistas = count($conquistas);

            $desbloqueadas = count(
                array_filter(
                    $conquistas,
                    fn($item) => $item['desbloqueada']
                )
            );
        ?>
        <span class="badge" style="background-color: #24483E;">
            <?= $desbloqueadas ?>
            de
            <?= $totalConquistas ?>
        </span>
    </div>
    <p class="text-muted mb-4">
        Continue lendo, conclua livros e participe dos
        desafios para desbloquear novas conquistas!
    </p>
    <div class="row g-3">
        <?php foreach ($conquistas as $conquista): ?>
            <div class="col-12 col-md-6 col-xl-4">
                <article class="card h-100 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span style="font-size: 32px;">
                                <?= e($conquista['icone']) ?>
                            </span>
                            <?php if ($conquista['desbloqueada']): ?>
                                <span class="badge" style="background-color: #24483E; color: white;">
                                    Desbloqueada
                                </span>
                            <?php else: ?>
                                <span class="badge" style=" background-color: #EAE5D8; color: #24483E;">
                                    Em progresso
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- Nome da conquista -->
                        <h3 class="h5 mb-2">
                            <?= e($conquista['titulo']) ?>
                        </h3>

                        <!-- Objetivo -->
                        <p class="text-muted mb-3">
                            <?= e($conquista['descricao']) ?>
                        </p>

                        <!-- Barra de progresso -->
                        <div class="progress mb-2" style="height: 10px;">
                            <div class="progress-bar" role="progressbar" style=" width: <?= (int) $conquista['percentual'] ?>%; background-color: #24483E;" aria-valuenow="<?= (int) $conquista['percentual'] ?>" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>

                        <!-- Progresso numérico -->
                        <div class="d-flex justify-content-between">
                            <small class="text-muted">
                                <?= e($conquista['valor_exibicao']) ?>
                                /
                                <?= e($conquista['meta_exibicao']) ?>
                            </small>

                            <small
                                style="color: #24483E; font-weight: 600;">
                                <?= (int) $conquista['percentual'] ?>%
                            </small>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
</section>