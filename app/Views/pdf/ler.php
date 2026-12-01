<div class="container py-4" style="max-width: 1050px;">
    <a href="<?= e(url('livro/index')) ?>" class="btn btn-outline-secondary mb-3">
        Voltar ao Acervo
    </a>
    <h1><?= e($livro['titulo']) ?></h1>
    <p class="text-muted">
        Por <?= e($livro['autor']) ?>
    </p>

    <iframe src="<?= e(url('pdf/arquivo/' . (int) $livro['id_livro'])) ?>" title="Leitura de <?= e($livro['titulo']) ?>" style="width: 100%; height: 75vh; border: 1px solid #D9D3C7; border-radius: 12px;"></iframe>

    <p class="mt-3">
        Se o PDF não aparecer,

        <a href="<?= e(url('pdf/arquivo/' . (int) $livro['id_livro'])) ?>" target="_blank" rel="noopener">
            abra em outra aba.
        </a>
    </p>

    <p class="text-muted small">
        A posição e o tempo de leitura do PDF
        ainda não são salvos automaticamente.
    </p>

</div>