<div class="container py-5" style="max-width: 850px;">
    <h1 class="mb-3">
        Questionário de hábitos de leitura
    </h1>
    <p class="text-muted">
        Etapa:
        <strong>
            <?= $etapa === 'inicial' ? 'Inicial' : 'Final' ?>
        </strong>
    </p>
    <p class="text-muted">
        Estas perguntas ajudam a conhecer seus hábitos
        de leitura e permitem acompanhar possíveis
        mudanças ao longo do uso do Shelfy.
    </p>
    <div class="alert alert-info">
        Responda de acordo com sua rotina real.
        Os dados serão associados à sua conta.
        A participação em pesquisas deverá ocorrer
        mediante informações e autorizações apropriadas.
    </div>
    <?php if ($registro): ?>
        <div class="alert alert-success">
            Questionário registrado com sucesso!
        </div>
        <p>
            Você já respondeu à etapa
            <strong><?= e($etapa) ?></strong>.
        </p>
        <p class="text-muted">
            Data:
            <?= e($registro['respondido_em']) ?>
        </p>
    <?php else: ?>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <strong>Corrija os campos:</strong>
                <ul class="mb-0">
                    <?php foreach ($errors as $erro): ?>
                        <li><?= e($erro) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <form method="POST"
              action="<?= e(url(
                  'questionario/salvar/' . $etapa
              )) ?>">
            <input type="hidden"
                   name="csrf"
                   value="<?= e($csrf) ?>">
            <!-- Frequência -->
            <div class="mb-4">
                <label class="form-label">
                    Quantos dias por semana você costuma ler?
                </label>
                <select name="dias_leitura_semana"
                        class="form-select" required>

                    <option value="">Selecione</option>
                    <?php for ($i = 0; $i <= 7; $i++): ?>
                        <option value="<?= $i ?>"
                            <?= (string) ($old['dias_leitura_semana'] ?? '') === (string) $i
                                ? 'selected' : '' ?>>
                            <?= $i ?> dias
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <!-- Tempo de leitura -->
            <div class="mb-4">
                <label class="form-label">
                    Quantos minutos você costuma ler por dia?
                </label>
                <input type="number"
                       name="minutos_leitura_dia"
                       class="form-control"
                       min="0" max="1440"
                       value="<?= e((string) ($old['minutos_leitura_dia'] ?? '')) ?>"
                       required>
            </div>
            <!-- Concentração -->
            <div class="mb-4">
                <label class="form-label">
                    Qual é sua dificuldade para se concentrar
                    durante a leitura?
                </label>
                <select name="dificuldade_concentracao"
                        class="form-select" required>

                    <option value="">Selecione</option>
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <option value="<?= $i ?>"
                            <?= (string) ($old['dificuldade_concentracao'] ?? '') === (string) $i
                                ? 'selected' : '' ?>>
                            <?= $i ?>
                        </option>
                    <?php endfor; ?>
                </select>
                <small class="text-muted">
                    1 = nenhuma dificuldade;
                    5 = muita dificuldade.
                </small>
            </div>

            <!-- Motivação -->
            <div class="mb-4">
                <label class="form-label">
                    Qual é seu nível de motivação para ler?
                </label>
                <select name="motivacao_leitura"
                        class="form-select" required>

                    <option value="">Selecione</option>

                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <option value="<?= $i ?>"
                            <?= (string) ($old['motivacao_leitura'] ?? '') === (string) $i
                                ? 'selected' : '' ?>>
                            <?= $i ?>
                        </option>
                    <?php endfor; ?>
                </select>
                <small class="text-muted">
                    1 = nenhuma motivação;
                    5 = muita motivação.
                </small>
            </div>

            <!-- Redes sociais -->
            <div class="mb-4">
                <label class="form-label">
                    Quantos minutos por dia você utiliza
                    redes sociais, aproximadamente?
                </label>
                <input type="number"
                       name="minutos_redes_sociais"
                       class="form-control"
                       min="0" max="1440"
                       value="<?= e((string) ($old['minutos_redes_sociais'] ?? '')) ?>"
                       required>
            </div>

            <!-- Gênero preferido -->
            <div class="mb-4">
                <label class="form-label">
                    Qual seu gênero literário preferido?
                </label>
                <input type="text"
                       name="genero_preferido"
                       class="form-control"
                       maxlength="80"
                       placeholder="Ex.: fantasia, romance, filosofia..."
                       value="<?= e(is_string($old['genero_preferido'] ?? null)
                       ? $old['genero_preferido'] : '') ?>">
            </div>
            <button type="submit"
                    class="btn btn-success">
                Enviar questionário
            </button>
        </form>
    <?php endif; ?>
    <a href="<?= e(url('home/index')) ?>"
       class="btn btn-outline-secondary mt-4">
        Voltar ao início
    </a>
</div>