<?php
$leitura = $leitura ?? null;
?>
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
        <span class="badge" style="background-color: #24483E; border: 1px solid #24483E; color: #FFFFFF;">
            <?= e($livro['genero']) ?>
        </span>
    </div>

    <?php if (empty($leitura)): ?>
        <div class="alert alert-info">
            Para guardar automaticamente sua posição,
            primeiro adicione este livro à sua estante.
        </div>
    <?php endif; ?>

    <article class="card shadow-sm" id="area-leitura"
        data-url-salvar="<?= e(url(
            'estante/salvarPosicao/' . (int) $livro['id_livro']
        )) ?>"
        data-csrf="<?= e($csrf) ?>"
        data-posicao-salva="<?=
            (int) ($leitura['posicao_texto'] ?? 0)
        ?>"
        data-pode-salvar="<?= $leitura ? '1' : '0' ?>" style="max-height: 65vh; overflow-y: auto;"
        data-url-tempo="<?= e(url('estante/registrarTempo/' . (int) $livro['id_livro'])) ?>"
        data-tempo-total="<?= (int) ($tempoTotal ?? 0) ?>"
        data-usuario-id="<?= (int) $_SESSION['usuario_id'] ?>">
        <div class="card-body p-4 p-md-5">
            <div style=" font-family: Georgia, serif; font-size: 19px; line-height: 1.9; white-space: pre-wrap;">
                <?= e($livro['texto_livro']) ?>
            </div>
        </div>
    </article>

    <div class="mt-4 mb-4">
        <div class="d-flex justify-content-between mb-2">
            <span>Posição no texto</span>
            <strong id="porcentagem-leitura">0%</strong>
        </div>
        <script src="<?= e(BASE_URL . '/public/js/progresso-leitura.js') ?>"></script>
        <div class="progress">
            <div id="barra-leitura" class="progress-bar" style="width: 0%; background-color: #24483E; border: 1px solid #24483E; color: #FFFFFF;"></div>
        </div>
        <p id="status-posicao" class="text-muted small mt-2">
            Aguardando leitura...
        </p>
    </div>
    <div class="card mt-4 shadow-sm">
        <div class="card-body text-center">
            <h5>⏱Tempo de leitura</h5>
            <h2 id="tempo-leitura">00:00:00</h2>
            <p id="status-cronometro" class="text-muted">
                Preparando cronômetro...
            </p>

            <div class="d-flex gap-2 flex-wrap mt-2">
                <button type="button" id="pausar-leitura" class="btn btn-sm" style=" border: 1px solid #24483E; color: #24483E;">
                    Pausar leitura
                </button>

                <button type="button" id="retomar-leitura" class="btn btn-sm" style=" background-color: #24483E; color: #FFFFFF;" hidden>
                    Ainda estou lendo
                </button>

            </div>

        </div>
    </div>

<?php if (
    !empty($leitura) &&
    $leitura['status'] !== 'concluido'
): ?>

    <div class="mt-4 mb-4">
        <form method="POST"  action="<?= e(url('estante/concluir/' . (int) $livro['id_livro'])) ?>">
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
            <button type="submit" class="btn" style=" background-color: #24483E; border: 1px solid #24483E; color: #FFFFFF;">
                Concluir leitura
            </button>
        </form>

    </div>
    <?php elseif (!empty($leitura)): ?>
        <div class="alert alert-success mt-4">
            Você já concluiu esta leitura!
        </div>
    <?php endif; ?>
</div>
<script src="<?= e(BASE_URL . '/public/js/cronometro-leitura.js') ?>"></script>