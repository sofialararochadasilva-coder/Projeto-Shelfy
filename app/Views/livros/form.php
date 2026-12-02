<?php
    $livro = $livro ?? [];
    $old = $old ?? [];

    $editando = isset($livro['id_livro']);
    $ehPdf = !empty($livro['pdf_arquivo']);
?>

<div class="container py-5">

    <h1><?= e($title) ?></h1>

    <p class="text-muted">
        Preencha as informações do livro que deseja
        adicionar à biblioteca Shelfy.
    </p>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <strong>Não foi possível cadastrar o livro:</strong>

            <ul class="mb-0">
                <?php foreach ($errors as $erro): ?>
                    <li><?= e($erro) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= e( $editando ? url('livro/update/' . (int) $livro['id_livro']) : url('livro/store')) ?>">

        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

        <div class="mb-3">
            <label for="titulo" class="form-label">
                Título do livro
            </label>
            <input type="text" class="form-control" id="titulo" name="titulo" maxlength="200" value="<?= e($old['titulo'] ?? $livro['titulo'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label for="autor" class="form-label">
                Autor
            </label>
            <input type="text" class="form-control" id="autor" name="autor" maxlength="150" value="<?= e($old['autor'] ?? $livro['autor'] ?? '') ?>" required>
        </div>

        <!-- Gênero literário -->
        <div class="mb-3">
            <label for="genero" class="form-label">
                Gênero literário
            </label>

            <?php
            $generoAtual = $old['genero'] ?? $livro['genero'] ?? '';
            ?>

            <select class="form-select"
                    id="genero"
                    name="genero"
                    required>

                <option value="">Selecione um gênero</option>

                <?php foreach (['Romance', 'Fantasia', 'Conto', 'Ficção', 'Poesia', 'Suspense', 'Filosóficos', 'Sociólogos', 'Outros'] as $genero): ?>
                    <option value="<?= e($genero) ?>"
                        <?= $generoAtual === $genero ? 'selected' : '' ?>>
                        <?= e($genero) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Sinopse -->
        <div class="mb-3">
            <label for="sinopse" class="form-label">
                Sinopse
            </label>

            <textarea class="form-control" id="sinopse" name="sinopse" rows="4" required>
                <?= e($old['sinopse'] ?? $livro['sinopse'] ?? '') ?> 
            </textarea>
        </div>

        <!-- Texto do livro -->

        <?php if (!$ehPdf): ?>
            <!-- Campo para livros tradicionais -->
            <div class="mb-3">
                <label for="texto_livro" class="form-label">
                    Conteúdo do livro
                </label>
                <textarea class="form-control" id="texto_livro" name="texto_livro" rows="8" required>
                    <?= e($old['texto_livro'] ?? $livro['texto_livro'] ?? '') ?>
                </textarea>
            </div>
        <?php else: ?>
            <!-- Informação para livros em PDF -->
            <div class="alert alert-info">
                <strong>Livro em PDF</strong>
                <p class="mb-0 mt-2">
                    Este livro possui um PDF cadastrado.
                    Você pode editar as informações acima
                    sem modificar o arquivo original.
                </p>
            </div>
        <?php endif; ?>

        <!-- Capa -->
        <div class="mb-3">
            <label for="capa_url" class="form-label">
                URL da capa (opcional)
            </label>

            <input type="url" class="form-control" id="capa_url" name="capa_url" maxlength="255" value="<?= e($old['capa_url'] ?? $livro['capa_url'] ?? '') ?>">
        </div>
        <button type="submit" class="btn btn-success">
            <?= $editando ? 'Salvar alterações' : 'Salvar livro' ?>
        </button>
    </form>
</div>