<!-- CABEÇALHO DA PÁGINA INICIAL -->
<header class="shelfy-home-header">
    <!-- Saudação -->
    <div class="shelfy-home-welcome">
        <p class="shelfy-home-date">
            <?= e($dataCabecalho) ?>
        </p>
        <h1>
            <?= e($saudacao) ?>,
            <?= e($primeiroNome) ?>.
        </h1>
    </div>

    <!-- Sequência e notificações -->
    <div class="shelfy-home-actions">
        <!-- Sequência de atividade -->
        <div class="shelfy-home-streak" title="<?= $sequencia['atividade_hoje'] ? 'Atividade de hoje registrada' : 'Faça uma atividade hoje' ?>">
            <span class="shelfy-streak-number">
                <?= (int) $sequencia['dias'] ?>
            </span>
            <span>
                <?= (int) $sequencia['dias'] === 1
                    ? 'dia'
                    : 'dias' ?>
                de sequência
            </span>
        </div>

        <!-- Painel de notificações -->
        <details class="shelfy-home-notifications">
            <summary class="shelfy-notification-button" aria-label="Ver notificações" title="Notificações">
                <i class="bi bi-bell"></i>
                <?php if ( $desafio && !$respostaDesafio): ?>
                    <span
                        class="shelfy-notification-dot"
                        aria-hidden="true"
                    ></span>
                <?php endif; ?>
            </summary>
            <div class="shelfy-notification-panel">
                <strong>Notificações</strong>
                <?php if ( $desafio && !$respostaDesafio): ?>
                    <p>
                        Você tem um desafio diário
                        disponível!
                    </p>
                    <a href="#desafio-do-dia">
                        Responder desafio
                    </a>
                <?php elseif ($desafio): ?>
                    <p>
                        Você já respondeu ao
                        desafio de hoje.
                    </p>
                    <a href="<?= e(url('desafio/historico')) ?>">
                        Ver meu histórico
                    </a>
                <?php else: ?>
                    <p>
                        Nenhum novo aviso hoje.
                    </p>
                <?php endif; ?>
            </div>
        </details>
    </div>
</header>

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
                    <div class="shelfy-castelo-visual">
                        <img src="<?= e(asset('img/castelos/' . $castelo['visual'] . '.png')) ?>" alt="<?= e($castelo['nome']) ?>" class="shelfy-castelo-img">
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

<!-- CONTINUE LENDO -->
<section class="shelfy-continue mb-4">
    <div class="shelfy-continue-header">
        <div>
            <p class="shelfy-continue-subtitle">
                CONTINUE SUA JORNADA
            </p>
            <h2>Leituras em andamento</h2>
        </div>
        <?php if (!empty($leiturasEmAndamento)): ?>
            <div class="shelfy-carousel-controls">
                <button type="button" class="shelfy-carousel-arrow" data-direcao="-1" aria-label="Ver livros anteriores">
                    <i class="bi bi-chevron-left"></i>
                </button>

                <button type="button" class="shelfy-carousel-arrow" data-direcao="1" aria-label="Ver próximos livros">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>
        <?php endif; ?>
    </div>
    <?php if (empty($leiturasEmAndamento)): ?>
        <div class="shelfy-continue-empty">
            <p>
                Você ainda não possui livros em andamento.
            </p>
            <a href="<?= e(url('livro/index')) ?>">
                Explorar o acervo
            </a>
        </div>
    <?php else: ?>
        <div id="carrossel-leituras" class="shelfy-carousel-track" tabindex="0" aria-label="Livros em andamento">
            <?php foreach ($leiturasEmAndamento as $leitura): ?>
                <?php
                $percentual = min(99,max(0, (int) round((int) ($leitura['posicao_texto'] ?? 0)/ 100)));
                $capa = trim((string) ($leitura['capa_url'] ?? ''));
                $capaValida = filter_var(
                    $capa,
                    FILTER_VALIDATE_URL
                ) && in_array(
                    strtolower(
                        (string) parse_url(
                            $capa,
                            PHP_URL_SCHEME
                        )
                    ),
                    ['http', 'https'],
                    true
                );
                ?>
                <article class="shelfy-reading-card">
                    <!-- Capa -->
                    <div class="shelfy-reading-cover">
                        <?php if ($capaValida): ?>
                            <img src="<?= e($capa) ?>" alt="Capa de <?= e($leitura['titulo']) ?>" loading="lazy">
                        <?php else: ?>
                            <div class="shelfy-cover-fallback">
                                <small>
                                    <?= e($leitura['genero']) ?>
                                </small>
                                <strong>
                                    <?= e($leitura['titulo']) ?>
                                </strong>
                                <span>✦</span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <!-- Informações -->
                    <div class="shelfy-reading-info">
                        <span class="shelfy-reading-genre">
                            <?= e($leitura['genero']) ?>
                        </span>
                        <h3 class="shelfy-reading-title">
                            <?= e($leitura['titulo']) ?>
                        </h3>
                        <p class="shelfy-reading-author">
                            <?= e($leitura['autor']) ?>
                        </p>
                        <div class="shelfy-reading-bottom">
                            <div class="shelfy-reading-percentage">
                                <span>Seu progresso</span>
                                <strong>
                                    <?= $percentual ?>%
                                </strong>
                            </div>
                            <div class="shelfy-reading-progress">
                                <div
                                    style="width: <?= $percentual ?>%"
                                ></div>
                            </div>
                            <a href="<?= e(url('livro/ler/' . (int) $leitura['id_livro'])) ?>" class="shelfy-reading-link">
                                Continuar leitura
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section id="desafio-do-dia" class="row g-4 mb-4">
    <?php
    $diasGrafico = ['Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb', 'Dom'];
    $totalSemana = array_sum($tempoSemana);
    $maiorDia = max($tempoSemana);
    ?>
    <div class="col-12 col-lg-6">
        <div class="card h-100 shadow-sm">
            <div class="card-body p-4">
                <p class="grafico-etiqueta">
                    SEU RITMO
                </p>
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <h3 class="grafico-titulo">
                        Tempo de leitura
                    </h3>
                    <span class="grafico-periodo">
                        Esta semana
                    </span>
                </div>
                <h2 class="grafico-total">
                    <?= intdiv($totalSemana, 3600) ?>h
                    <?= intdiv($totalSemana % 3600, 60) ?>min
                </h2>
                <div class="grafico-semana">
                    <?php foreach ($tempoSemana as $dia => $segundos): ?>
                        <?php
                        $altura = $segundos > 0
                            ? max(5, round(
                                $segundos / max(1, $maiorDia) * 100
                            ))
                            : 0;
                        $destaque = (
                            $segundos > 0 &&
                            $segundos === $maiorDia
                        );
                        ?>
                        <div class="grafico-dia">
                            <div class="grafico-trilha">
                                <div class="grafico-barra <?= $destaque ? 'destaque' : '' ?>" style="height: <?= $altura ?>%;" title="<?= (int) round($segundos / 60) ?> minutos"></div>
                            </div>
                            <span>
                                <?= $diasGrafico[$dia] ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-6">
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

<script src="<?= e(asset('js/carrossel-home.js')) ?>" defer>
</script>