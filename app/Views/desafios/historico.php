<div class="container py-5">
    <h1 class="mb-3">
        Histórico de desafios
    </h1>
    <p class="text-muted mb-4">
        Revise suas respostas e acompanhe
        seus conhecimentos.
    </p>

    <!-- Resumo das participações -->
    <div class="row g-3 mb-5">
        <div class="col-12 col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <p class="text-muted">
                        Desafios respondidos
                    </p>
                    <h3>
                        <?= (int) $sabedoria['respondidos'] ?>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <p class="text-muted">
                        Respostas corretas
                    </p>
                    <h3>
                        <?= (int) $sabedoria['acertos'] ?>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <p class="text-muted">
                        Pontos de sabedoria
                    </p>
                    <h3>
                        <?= (int) $sabedoria['pontos'] ?>
                    </h3>
                </div>
            </div>
        </div>

    </div>
    <h2 class="mb-4">
        Minhas respostas
    </h2>
    <?php if (empty($historico)): ?>
        <div class="alert alert-info">
            Você ainda não respondeu nenhum desafio.
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($historico as $item): ?>
                <?php
                $marcada = $item['alternativa_marcada'];
                $correta = $item['resposta_correta'];
                $acertou = $marcada === $correta;
                $alternativas = [
                    'A' => $item['alternativa_a'],
                    'B' => $item['alternativa_b'],
                    'C' => $item['alternativa_c'],
                    'D' => $item['alternativa_d']
                ];
                $pontos = $acertou
                    ? $sabedoria['pontos_por_acerto']
                    : 0;
                ?>
                <div class="col-12">
                    <article class="card shadow-sm">
                        <div class="card-body p-4">
                            <!-- Resultado -->
                            <span class="badge <?= $acertou
                                ? 'bg-success'
                                : 'bg-danger' ?>">
                                <?= $acertou
                                    ? 'Resposta correta'
                                    : 'Resposta incorreta' ?>
                            </span>

                            <!-- Data -->
                            <p class="text-muted small mt-3">
                                Respondido em:
                                <?= date(
                                    'd/m/Y H:i',
                                    strtotime($item['respondido_em'])
                                ) ?>
                            </p>
                            <!-- Pergunta -->
                            <h4 class="mb-3">
                                <?= e($item['enunciado']) ?>
                            </h4>
                            <!-- Alternativa escolhida -->
                            <p>
                                <strong>Sua resposta:</strong>
                                <?= e($marcada) ?>
                                <?= e(
                                    $alternativas[$marcada]
                                    ?? 'Indisponível'
                                ) ?>
                            </p>

                            <!-- Alternativa correta -->
                            <p>
                                <strong>Resposta correta:</strong>
                                <?= e($correta) ?>
                                <?= e(
                                    $alternativas[$correta]
                                    ?? 'Indisponível'
                                ) ?>
                            </p>

                            <!-- Explicação -->
                            <?php if (!empty($item['explicacao'])): ?>
                                <div class="alert alert-light border">
                                    <strong>Explicação:</strong>
                                    <p class="mb-0 mt-2">
                                        <?= e($item['explicacao']) ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                            <!-- Pontuação -->
                            <p class="fw-bold text-success mb-0">
                                +<?= (int) $pontos ?>
                                pontos de sabedoria
                            </p>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <a href="<?= e(url('home/index')) ?>"
       class="btn btn-outline-success mt-4">
        Voltar ao início
    </a>
</div>