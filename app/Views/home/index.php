<!-- Indicador da sequência de atividade -->
<div class="d-flex
            justify-content-start
            justify-content-md-end
            mb-4">
    <div class="bg-white border rounded-pill px-3 py-2">
        <span aria-hidden="true"></span>
        <strong>
            <?= (int) $sequencia['dias'] ?>
        </strong>
        <?= (int) $sequencia['dias'] === 1
            ? 'dia'
            : 'dias' ?> de sequência
        <small class="d-block text-muted">
            <?= $sequencia['atividade_hoje']
                ? 'Atividade de hoje registrada!'
                : 'Faça uma atividade hoje para continuar.' ?>
        </small>
    </div>
</div>

<section class="row g-3 g-lg-4 mb-4">
    <!-- Card principal do castelo -->
    <div class="col-12 col-lg-8">
        <article class="card h-100 shadow-sm">
            <div class="row g-0 h-100">
                <div class="col-12 col-md-7">
                    <div class="card-body p-4">
                        <span class="badge bg-success mb-3">
                            Castelo nível <?= (int) $castelo['nivel'] ?>
                        </span>
                        <h2>
                            <?= e($castelo['nome']) ?>
                        </h2>
                        <p>
                            Cada página lida fortalece
                            os alicerces do seu reino.
                        </p>
                        <a href="<?= e(url('castelo/index')) ?>"class="btn btn-success mt-3">
                            Ver meu castelo
                        </a>
                    </div>
                </div>

                <!-- Área reservada à imagem -->
                <div class="col-12 col-md-5">
                    <div class="h-100 p-4 bg-light
                                d-flex align-items-center
                                justify-content-center">
                        <div class="text-center">
                            <p class="mb-1">
                                Visual do castelo
                            </p>
                            <small class="text-muted">
                                <?= e($castelo['visual']) ?>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </article>
    </div>
    <!-- Card da próxima conquista -->
    <div class="col-12 col-lg-4">
        <aside class="card h-100 shadow-sm">
            <div class="card-body p-4">
                <small class="text-muted">
                    PRÓXIMA CONQUISTA
                </small>
                <h3 class="mt-2">
                    <?= e(
                        $castelo['proximo_nome']
                        ?? 'Nível máximo alcançado'
                    ) ?>
                </h3>
                <p>
                    Evolução:
                    <?= (int) $castelo['progresso'] ?>%
                </p>
                <div class="progress mb-4">
                    <div
                        class="progress-bar bg-success"
                        style="width: <?= (int) $castelo['progresso'] ?>%">
                    </div>
                </div>
                <p>
                    <strong>Livros concluídos:</strong>
                    <?= (int) $resumo['concluidos'] ?>
                </p>
                <p>
                    <strong>Livros iniciados:</strong>
                    <?= (int) $resumo['iniciados'] ?>
                </p>
                <?php if ($castelo['proximo_nome'] !== null): ?>
                    <p>
                        <strong>Tempo restante:</strong>
                        <?= (int) ceil(
                            $castelo['faltam_segundos'] / 60
                        ) ?> minutos
                    </p>
                <?php endif; ?>
                <p>
                  <strong>Desafios respondidos:</strong>
                  <?= (int) $sabedoria['respondidos'] ?>
                </p>
                <p>
                  <strong>Desafios corretos:</strong>
                  <?= (int) $sabedoria['acertos'] ?>
                </p>
            </div>
        </aside>
    </div>
</section>

<section class="row g-4 mb-4">
    <div class="col-12 col-lg-5 ms-lg-auto">
        <div class="card shadow-sm h-100">
            <div class="card-body p-4">
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <span class="text-muted small">
                  ✨ DESAFIO DO DIA
                </span>
                <!--<span class="stayle="font-size: 1.2rem;" class="badge #FFFDD0">
                  //<?//= (int) $sabedoria['pontos'] ?>
                  pontos de sabedoria
                </span>-->
              </div>
              <p class="text-muted small">
                  Cada acerto vale
                  <?= (int) $sabedoria['pontos_por_acerto'] ?>
                  pontos.
              </p>
                <?php if (!$desafio): ?>
                    <p>
                        Ainda não existe um desafio
                        cadastrado para hoje.
                    </p>
                <?php else: ?>
                    <h3 class="mb-4">
                        <?= e($desafio['enunciado']) ?>
                    </h3>
                    <?php if ($respostaDesafio): ?>
                        <?php
                          $acertou = $respostaDesafio['alternativa_marcada'] === $respostaDesafio['resposta_correta'];?>
                        <p class="mt-3 mb-0 fw-bold">
                          <?php if ($acertou): ?>
                            +<?= (int) $sabedoria['pontos_por_acerto'] ?>
                            pontos de sabedoria por este acerto!
                          <?php else: ?>
                            Nenhum ponto recebido neste desafio.
                            Continue aprendendo!
                          <?php endif; ?>
                        </p>
                        <div class="alert <?= $acertou
                            ? 'alert-success'
                            : 'alert-warning' ?>">
                            <strong>
                                <?= $acertou
                                    ? 'Resposta correta!'
                                    : 'Resposta incorreta.' ?>
                            </strong>
                            <p class="mb-1 mt-2">
                                Sua resposta:
                                <?= e(
                                    $respostaDesafio['alternativa_marcada']
                                ) ?>
                            </p>
                            <p class="mb-1">
                                Resposta correta:
                                <?= e(
                                    $respostaDesafio['resposta_correta']
                                ) ?>
                            </p>
                            <p class="mb-0">
                                <?= e(
                                    $respostaDesafio['explicacao'] ?? ''
                                ) ?>
                            </p>
                        </div>
                    <?php else: ?>
                        <form method="POST"
                              action="<?= e(url(
                                  'desafio/responder/' .
                                  (int) $desafio['id_desafio']
                              )) ?>">
                            <input type="hidden"
                                   name="csrf"
                                   value="<?= e($csrf) ?>">
                            <div class="row g-2 mb-3">
                                <?php foreach (
                                    ['A', 'B', 'C', 'D'] as $letra
                                ): ?>
                                    <div class="col-12 col-sm-6">
                                        <label class="d-block border rounded p-3 h-100">
                                            <input type="radio"
                                                   name="alternativa"
                                                   value="<?= e($letra) ?>"
                                                   required>
                                            <strong>
                                                <?= e($letra) ?>
                                            </strong>
                                            <?= e(
                                                $desafio[
                                                    'alternativa_' .
                                                    strtolower($letra)
                                                ]
                                            ) ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button type="submit"
                                    class="btn btn-success">
                                Confirmar resposta
                            </button>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>