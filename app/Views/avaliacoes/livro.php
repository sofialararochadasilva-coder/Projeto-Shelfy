<div class="container py-5">
    <a href="<?= e(url('livro/index')) ?>"
       class="btn btn-outline-secondary mb-4">
        Voltar ao acervo
    </a>
    <h1 class="mb-2">
        <?= e($livro['titulo']) ?>
    </h1>
    <p class="text-muted">
        Por <?= e($livro['autor']) ?>
    </p>

    <!-- Resumo das avaliações -->
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">
            <h2 class="h5">Avaliação dos leitores</h2>
            <?php if ($resumo['quantidade'] > 0): ?>
                <h3>
                    ⭐ <?= number_format(
                        $resumo['media'],
                        1,
                        ',',
                        '.'
                    ) ?> / 5
                </h3>
                <p class="text-muted mb-0">
                    <?= (int) $resumo['quantidade'] ?>
                    avaliação(ões)
                </p>
            <?php else: ?>
                <p class="text-muted mb-0">
                    Este livro ainda não possui avaliações.
                </p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Mensagens -->
    <?php if ($flash): ?>
        <div class="alert <?= $flash['tipo'] === 'sucesso' ? 'alert-success' : 'alert-danger' ?>">
            <?= e($flash['mensagem']) ?>
        </div>
    <?php endif; ?>

    <!-- Formulário do usuário -->
    <div class="card shadow-sm mb-5">
        <div class="card-body p-4">
            <h2 class="h4 mb-4">
                <?= $minhaAvaliacao ? 'Editar minha avaliação' : 'Avaliar este livro' ?>
            </h2>
            <form method="POST" action="<?= e(url('avaliacao/salvar/' .(int) $livro['id_livro'])) ?>">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <!-- Nota -->
                <div class="mb-3">
                    <label for="nota" class="form-label">
                        Sua nota
                    </label>
                    <select id="nota" name="nota" class="form-select" required>
                        <option value="">
                            Selecione uma nota
                        </option>
                        <?php
                        $rotulos = [
                            5 => 'Excelente',
                            4 => 'Muito bom',
                            3 => 'Bom',
                            2 => 'Regular',
                            1 => 'Ruim'
                        ];
                        ?>
                        <?php foreach ($rotulos as $nota => $rotulo): ?>
                            <option
                                value="<?= $nota ?>" <?= (int) ($minhaAvaliacao['nota'] ?? 0) === $nota ? 'selected' : '' ?>>
                                <?= $nota ?> estrela(s)
                                - <?= e($rotulo) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Comentário -->
                <div class="mb-3">
                    <label for="comentario" class="form-label">
                        Seu comentário (opcional)
                    </label>
                    <textarea id="comentario" name="comentario" class="form-control" rows="5" maxlength="1500" placeholder="O que você achou deste livro?">
                        <?= e($minhaAvaliacao['comentario'] ?? '') ?>
                    </textarea>
                    <small class="text-muted">
                        Máximo de 1500 caracteres.
                    </small>
                </div>
                <button type="submit" class="btn" style="background-color: #24483E; border: 1px solid #24483E; color: #FFFFFF;">
                    <?= $minhaAvaliacao ? 'Atualizar avaliação' : 'Publicar avaliação' ?>
                </button>
            </form>
        </div>
    </div>

    <!-- Lista das avaliações -->
    <h2 class="h4 mb-4">
        Opiniões dos leitores
    </h2>
    <?php if (empty($avaliacoes)): ?>
        <div class="alert alert-info">
            Seja a primeira pessoa a avaliar este livro!
        </div>
    <?php else: ?>
        <?php foreach ($avaliacoes as $avaliacao): ?>
            <?php
                $nota = (int) $avaliacao['nota'];
                $data = $avaliacao['atualizado_em'] ?: $avaliacao['criado_em'];
            ?>
            <article class="card shadow-sm mb-3">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start gap-3">
                        <div>
                            <h3 class="h6 mb-2">
                                <?= e( $avaliacao['nome_usuario']) ?>
                            </h3>
                            <p class="mb-2" style="color: #C29B61;">
                                <?= str_repeat('★', $nota) ?>
                                <?= str_repeat('☆', max(0, 5 - $nota)) ?>
                            </p>
                        </div>
                        <small class="text-muted">
                            <?= date( 'd/m/Y', strtotime($data)) ?>
                        </small>
                    </div>

                    <?php if (!empty( $avaliacao['comentario'])): ?>
                        <p class="mb-0" style="white-space: pre-wrap;">
                            <?= e($avaliacao['comentario']) ?>
                         </p>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</div>