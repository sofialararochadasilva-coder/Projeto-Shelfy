<div class="container py-5" style="max-width: 750px;">
    <h1>Cadastrar livro em PDF</h1>
    <p class="text-muted">
        Apenas administradores podem enviar PDFs.
        Tamanho máximo: 15 MB.
    </p>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $erro): ?>
                <p><?= e($erro) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="<?= e(url('pdf/store')) ?>" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
        <div class="mb-3">
            <label for="titulo" class="form-label">
                Título
            </label>

            <input type="text" id="titulo" name="titulo" class="form-control" maxlength="200" value="<?= e($old['titulo'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label for="autor" class="form-label">
                Autor
            </label>

            <input type="text" id="autor" name="autor" class="form-control" maxlength="150" value="<?= e($old['autor'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label for="genero" class="form-label">
                Gênero
            </label>

            <select id="genero" name="genero" class="form-select" required>
                <option value="">Selecione</option>
                <?php foreach (
                    ['Romance', 'Fantasia', 'Conto',
                     'Ficção', 'Poesia', 'Outros']
                    as $genero
                ): ?>
                    <option
                        value="<?= e($genero) ?>"
                        <?= ($old['genero'] ?? '') === $genero
                            ? 'selected'
                            : '' ?>
                    >
                        <?= e($genero) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="sinopse" class="form-label">
                Sinopse
            </label>

            <textarea id="sinopse" name="sinopse" class="form-control" rows="4" required
            ><?= e($old['sinopse'] ?? '') ?></textarea>
        </div>

        <div class="mb-3">
            <label for="capa_url" class="form-label">
                URL da capa (opcional)
            </label>

            <input type="url" id="capa_url" name="capa_url" class="form-control" value="<?= e($old['capa_url'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label for="arquivo_pdf" class="form-label">
                Arquivo PDF
            </label>

            <input type="file" id="arquivo_pdf" name="arquivo_pdf" class="form-control" accept=".pdf,application/pdf" required>

            <small class="text-muted">
                Envie somente obras com autorização
                para distribuição.
            </small>
        </div>

        <button type="submit" class="btn" style="background-color:#24483E; color:white;">
            Salvar PDF no Acervo
        </button>
        <a href="<?= e(url('livro/index')) ?>" class="btn btn-outline-secondary">
            Cancelar
        </a>
    </form>
</div>