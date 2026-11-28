<?php
    // Mensagens de confirmação e erros.
    $old = $flash['old'] ?? [];
    // Formata o tempo acumulado.
    $formatarTempo = function (int $segundos): string {
        return sprintf(
            '%02d:%02d:%02d',
            intdiv($segundos, 3600),
            intdiv($segundos % 3600, 60),
            $segundos % 60
        );
    };
?>


<!-- Perfil do usuário com foto editável -->
<div class="card shadow-sm mb-4">
    <div class="card-body p-4">
        <!-- Cabeçalho do perfil -->
        <div class="d-flex align-items-center gap-3">
            <!-- Foto clicável -->
            <button type="button" id="botaoFotoPerfil" class="btn p-0 border-0 bg-transparent" aria-label="Alterar foto de perfil" aria-expanded="false" aria-controls="painelFotoPerfil" title="Clique para alterar sua foto">

                <?php if (!empty($usuario['foto_perfil'])): ?>
                    <img src="<?= e( BASE_URL . '/public/uploads/perfis/' . rawurlencode($usuario['foto_perfil'])) ?>" alt="Minha foto de perfil" class="rounded-circle" style=" width: 90px; height: 90px; object-fit: cover; border: 3px solid #C29B61;">

                <?php else: ?>
                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style=" width: 90px; height: 90px; font-size: 40px; border: 3px solid #C29B61;">
                        👤
                    </div>
                <?php endif; ?>
            </button>

            <!-- Informações pessoais -->
            <div>
                <h2 class="h4 mb-1">
                    <?= e($usuario['nome']) ?>
                </h2>
                 <p class="text-muted mb-2">
                    <?= e($usuario['email']) ?>
                </p>
                <span class="badge accordion-button collapsed" style="background-color: #24483E; color: #fff; font-size: 0.9rem; font-family: 'Times New Roman', Times, serif;">
                    <?= e($usuario['tipo']) ?>
                </span>
                <p class="text-muted small mt-2 mb-0">
                    Clique na foto para alterar
                </p>
            </div>
        </div>

        <!-- Formulário inicialmente escondido -->
        <div id="painelFotoPerfil" class="mt-4 pt-3 border-top" hidden>
            <h3 class="h5 mb-3">
                 Alterar foto de perfil
            </h3>
            <form method="POST" action="<?= e(url('perfil/salvarFoto')) ?>" enctype="multipart/form-data">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <div class="mb-3">
                    <label for="foto" class="form-label">
                        Escolher nova foto
                    </label>
                    <input type="file" name="foto" id="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp" required>
                    <small class="text-muted">
                        JPG, PNG ou WebP.
                        Máximo de 2 MB.
                    </small>
                </div>
                <button type="submit" class="btn #24483E">
                    Salvar foto
                </button>
            </form>
        </div>
    </div>

    <!-- Resumo das conquistas -->
    <h2 class="h4 mb-3">Minha jornada</h2>
    <div class="row g-3 mb-5">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <p class="text-muted">Livros iniciados</p>
                    <h3><?= (int) $resumo['iniciados'] ?></h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <p class="text-muted">Livros concluídos</p>
                    <h3><?= (int) $resumo['concluidos'] ?></h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <p class="text-muted">Tempo de leitura</p>
                    <h3>
                        <?= $formatarTempo(
                            $resumo['total_segundos']
                        ) ?>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <p class="text-muted">Pontos de sabedoria</p>
                    <h3>
                        <?= (int) $sabedoria['pontos'] ?>
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Formulário de dados pessoais -->
        <div class="col-12 col-lg-6">
            <div class="card h-100 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h4 mb-4">
                        Informações pessoais
                    </h2>
                    <form method="POST"
                          action="<?= e(url(
                              'perfil/salvarDados'
                          )) ?>">
                        <input type="hidden"
                               name="csrf"
                               value="<?= e($csrf) ?>">
                        <div class="mb-3">
                            <label for="nome"
                                   class="form-label">
                                Nome
                            </label>
                            <input type="text"
                                   class="form-control"
                                   id="nome"
                                   name="nome"
                                   maxlength="100"
                                   value="<?= e(
                                       $old['nome']
                                       ?? $usuario['nome']
                                   ) ?>"
                                   required>
                        </div>
                        <div class="mb-3">
                            <label for="email"
                                   class="form-label">
                                E-mail
                            </label>
                            <input type="email"
                                   class="form-control"
                                   id="email"
                                   name="email"
                                   maxlength="150"
                                   value="<?= e(
                                       $old['email']
                                       ?? $usuario['email']
                                   ) ?>"
                                   required>
                        </div>
                        <button type="submit" class="btn btn-success">
                            Salvar alterações
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Formulário de alteração de senha -->
        <div class="col-12 col-lg-6">
            <div class="card h-100 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h4 mb-4">
                        Segurança da conta
                    </h2>
                    <form method="POST"
                          action="<?= e(url(
                              'perfil/alterarSenha'
                          )) ?>">
                        <input type="hidden"
                               name="csrf"
                               value="<?= e($csrf) ?>">
                        <div class="mb-3">
                            <label for="senha_atual"
                                   class="form-label">
                                Senha atual
                            </label>
                            <input type="password"
                                   class="form-control"
                                   id="senha_atual"
                                   name="senha_atual"
                                   autocomplete="current-password"
                                   required>
                        </div>
                        <div class="mb-3">
                            <label for="nova_senha"
                                   class="form-label">
                                Nova senha
                            </label>
                            <input type="password"
                                   class="form-control"
                                   id="nova_senha"
                                   name="nova_senha"
                                   autocomplete="new-password"
                                   minlength="8"
                                   required>
                        </div>
                        <div class="mb-3">
                            <label for="confirmar_senha"
                                   class="form-label">
                                Confirmar nova senha
                            </label>
                            <input type="password"
                                   class="form-control"
                                   id="confirmar_senha"
                                   name="confirmar_senha"
                                   autocomplete="new-password"
                                   minlength="8"
                                   required>
                        </div>
                        <button type="submit"
                                class="btn btn-outline-success">
                            Alterar senha
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const botao = document.getElementById('botaoFotoPerfil');
        const painel = document.getElementById('painelFotoPerfil');
        if (!botao || !painel) {
            return;
        }
        botao.addEventListener('click', function () {
            // Verifica se o formulário está fechado.
            const estaFechado = painel.hidden;
            // Alterna a visibilidade.
            painel.hidden = !estaFechado;
            // Atualiza a informação de acessibilidade.
            botao.setAttribute(
                'aria-expanded',
                String(estaFechado)
            );
        });
    });
</script>
