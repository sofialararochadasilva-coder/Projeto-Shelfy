<?php
$arquivoPdf = url('pdf/arquivo/' . (int) $livro['id_livro']);
?>

<section class="shelfy-pdf-pagina" id="area-leitura" data-url-tempo="<?= e(url('estante/registrarTempo/' . (int) $livro['id_livro'])) ?>" data-csrf="<?= e($csrf) ?>" data-usuario-id="<?= (int) $_SESSION['usuario_id'] ?>" data-tempo-total="<?= (int) $tempoTotal ?>" data-pode-salvar="<?= $leitura ? '1' : '0' ?>">
    <!-- Navegação -->
    <div class="shelfy-pdf-navegacao">
        <a href="<?= e(url('livro/index')) ?>" class="shelfy-pdf-voltar">
            <i class="bi bi-arrow-left"></i>
            Voltar ao acervo
        </a>

        <span class="shelfy-pdf-caminho">
            ACERVO / LEITURA DIGITAL
        </span>

    </div>

    <!-- Cabeçalho do livro -->
    <header class="shelfy-pdf-cabecalho">
        <div class="shelfy-pdf-informacoes">
            <span class="shelfy-pdf-etiqueta">
                <i class="bi bi-book-half"></i>
                SUA SALA DE LEITURA
            </span>
            <h1><?= e($livro['titulo']) ?></h1>
            <p class="shelfy-pdf-autor">
                <i class="bi bi-feather"></i>
                <?= e($livro['autor']) ?>
            </p>
            <span class="shelfy-pdf-genero">
                <?= e($livro['genero']) ?>
            </span>
        </div>

        <a href="<?= e($arquivoPdf) ?>" target="_blank" rel="noopener" class="shelfy-pdf-abrir">
            <i class="bi bi-box-arrow-up-right"></i>
            Abrir PDF em outra aba
        </a>
    </header>

    <!-- Visualizador -->
    <div class="shelfy-pdf-painel">
        <div class="shelfy-pdf-painel-topo">
            <div class="shelfy-pdf-painel-nome">
                <i class="bi bi-file-earmark-pdf"></i>
                Leitor digital
            </div>
            <span class="shelfy-pdf-painel-dica">
                Use a barra do PDF para navegar pelas páginas
            </span>
        </div>

        <iframe src="<?= e($arquivoPdf) ?>" title="Leitura de <?= e($livro['titulo']) ?>" class="shelfy-pdf-visualizador">
        </iframe>
    </div>

    <!-- Cronômetro da leitura em PDF -->
    <div class="card shadow-sm mt-4" style="border-radius: 14px;">
        <div class="card-body text-center p-4">
            <h5 style="color: #24483E;">
                <i class="bi bi-clock-history"></i>
                Tempo de leitura
            </h5>
            <h2 id="tempo-leitura"
                style="color: #24483E; font-size: 32px; font-weight: bold; margin: 15px 0;">
                00:00:00
            </h2>

            <p id="status-cronometro"
            class="text-muted small">
                Preparando cronômetro...
            </p>

            <?php if (!$leitura): ?>
                <p class="small">
                    Adicione o livro à sua estante
                    para registrar o tempo.
                </p>
            <?php endif; ?>

            <div class="d-flex justify-content-center
                        gap-2 flex-wrap mt-3">

                <button type="button" id="pausar-leitura" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-pause-fill"></i>
                    Pausar leitura
                </button>

                <button type="button" id="retomar-leitura" class="btn btn-sm" style="background: #24483E; color: white;" hidden>
                    Ainda estou lendo
                </button>
            </div>
        </div>
    </div>

    <!-- Informação inferior -->
    <div class="shelfy-pdf-rodape">
        <i class="bi bi-info-circle"></i>
        <span>
            O registro de páginas e do tempo de leitura
            estará disponível em uma próxima atualização.
        </span>
    </div>
</section>
<script src="<?= e(asset('js/cronometro-leitura.js')) ?>"></script>