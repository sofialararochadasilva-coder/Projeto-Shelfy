<?php
  // Detecta a rota atual para destacar o item ativo no menu lateral
  $rotaAtual = trim($_GET['url'] ?? 'home/index', '/');
  $nomeUsuario = $_SESSION['usuario_nome'] ?? 'Leitor';
  $fotoUsuario = $_SESSION['usuario_foto'] ?? null;

  // Confere se a foto pertence ao formato
  // de nome que o Shelfy gera durante o upload.
  $temFoto = is_string($fotoUsuario) && preg_match('/\A[a-f0-9]{32}\.(jpg|png|webp)\z/',$fotoUsuario) && is_file(dirname(__DIR__, 3). '/public/uploads/perfis/'. $fotoUsuario);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>
    <?= e($title ?? $tituloPagina ?? 'Shelfy - Seu Reino de Leitura') ?>
  </title>
  <!-- Bootstrap 5 CSS e Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- CSS Oficial do Shelfy -->
  <link rel="stylesheet" href="<?= e(asset('css/estilo.css')) ?>">
</head>

<body>
  <!-- Barra Superior visível APENAS no celular/tablet (< 992px) para abrir o menu -->
  <header class="shelfy-mobile-header d-lg-none">
    <button class="btn shelfy-btn-menu-mobile" type="button" id="btnAbrirSidebar" aria-label="Abrir menu aria-controls="shelfySidebar" aria-expanded="false"">
      <i class="bi bi-list fs-4"></i>
    </button>
    <a href="<?= e(url('home/index')) ?>" class="shelfy-brand-mobile">
      <img src="<?= e(asset('img/logo-shelfy.png')) ?>" alt="Logo Shelfy" class="shelfy-logo-mobile">
    </a>
    <div style="width: 38px;"></div> <!-- Espaçador para centralizar a logo -->
  </header>

  <!-- Fundo escuro ao abrir menu no celular -->
  <div class="shelfy-backdrop" id="shelfyBackdrop"></div>

  <div class="shelfy-app-wrapper">
    <!-- ==========================================
         BARRA LATERAL FIXA (VERDE FLORESTA)
         ========================================== -->
    <aside class="shelfy-sidebar" id="shelfySidebar">
      <!-- Logo Shelfy -->
      <div class="shelfy-sidebar-header">
        <a href="<?= e(url('home/index')) ?>" class="shelfy-brand">
          <img src="<?= e(asset('img/logo-shelfy.png')) ?>" alt="Logo Shelfy" class="shelfy-logo-sidebar">
          <span class="shelfy-brand-text">shelfy</span>
        </a>
        <button class="btn text-white d-lg-none p-0" id="btnFecharSidebar" aria-label="Fechar menu">
          <i class="bi bi-x-lg"></i>
        </button>
      </div>

      <!-- Navegação Principal -->
      <nav class="shelfy-nav flex-grow-1">
        <div class="shelfy-nav-label">SEU REINO</div>

        <ul class="shelfy-nav-list">
          <li>
            <a href="<?= BASE_URL ?>/home/index"
               class="shelfy-nav-link <?= str_starts_with($rotaAtual, 'home') ? 'active' : '' ?>">
              <i class="bi bi-house-door"></i>
              <span>Início</span>
            </a>
          </li>

          <li>
            <a href="<?= e(url('livro/index')) ?>" class="shelfy-nav-link <?= str_starts_with($rotaAtual, 'livro/') ? 'active' : '' ?>">
                <i class="bi bi-journal-bookmark"></i>
                <span>Acervo</span>
            </a>
          </li>

          <li>
            <a href="<?= e(url('estante/index')) ?>"
               class="shelfy-nav-link">
              <i class="bi bi-book"></i>
              <span>Minhas leituras</span>
            </a>
          </li>
          
          <li>
            <a href="<?= e(url('estante/concluidos')) ?>"
               class="shelfy-nav-link">
              <i class="bi bi-book-half"></i>
              <span>Concluídos</span>
            </a>
          </li>

          <li>
            <a href="<?= e(url('estatisticas/index')) ?>" class="shelfy-nav-link">
                <i class="bi bi-bar-chart-line"></i>
                <span>Estatísticas</span>
            </a>
          </li>
          <li>
            <a href="<?= e(url('desafio/historico')) ?>" class="shelfy-nav-link">
              <i class="bi bi-journal-check"></i>
              <span>Histórico de desafios</span>
            </a>
          </li>
          <li>
            <a href="<?= e(url('questionario/index/inicial')) ?>" class="shelfy-nav-link">
              <i class="bi bi-question-circle"></i>
              <span>Questionário</span>
            </a>
          </li>
        </ul>

        <!-- Card de Citação Filosófica -->
        <div class="shelfy-quote-card mt-4">
          <i class="bi bi-stars shelfy-quote-icon"></i>
          <p class="shelfy-quote-text">
            “Conhecer a si mesmo é o começo de toda sabedoria.”
          </p>
          <span class="shelfy-quote-author">— Aristóteles</span>
        </div>
      </nav>

      <!-- Rodapé da Sidebar (Sair + Mini Perfil) -->
      <div class="shelfy-sidebar-footer">
        <form method="POST" action="<?= e(url('auth/logout')) ?>" class="mb-2">
          <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
          <button type="submit" class="shelfy-nav-link shelfy-logout-button">
            <i class="bi bi-box-arrow-left"></i>
            <span>Sair do reino</span>
          </button>
        </form>
        <a href="<?= e(url('perfil/index')) ?>" class="shelfy-user-mini" aria-label="Abrir meu perfil">
          <?php if ($temFoto): ?>
          <img src="<?= e(asset('uploads/perfis/' . $fotoUsuario)) ?>" alt="Foto de perfil" class="shelfy-user-avatar">
          <?php else: ?>
            <span class="shelfy-user-avatar shelfy-avatar-padrao">
                <i class="bi bi-person-fill"></i>
            </span>
          <?php endif; ?>
          <span class="shelfy-user-name text-truncate">
              <?= e($nomeUsuario) ?>
          </span>
          <i class="bi bi-arrow-up-right ms-auto small" aria-hidden="true"></i>
        </a>
      </div>
    </aside>

    <!-- ==========================================
         ÁREA PRINCIPAL DE CONTEÚDO (PAPEL CREME)
         ========================================== -->

    <main class="shelfy-main-content" id="inicio-pagina">
        <!-- Conteúdo normal de cada página -->
        <div class="shelfy-conteudo-pagina">
            <?= $content ?>
        </div>
        <!-- RODAPÉ DO SHELFY -->
        <footer class="shelfy-footer">
            <div class="shelfy-footer-grid">
                <!-- Apresentação -->
                <div class="shelfy-footer-sobre">
                    <div class="shelfy-footer-logo">
                      <img src="<?= e(asset('img/logo-shelfy.png')) ?>" alt="">
                      <strong>shelfy</strong>
                    </div>
                    <p>
                      Seu reino de leitura e conhecimento.
                      Descubra histórias, desenvolva hábitos
                      e evolua a cada página.
                    </p>

                    <span class="shelfy-footer-frase">
                      ✦ Cada página, uma conquista.
                    </span>
                </div>

                <!-- Navegação -->
                <nav class="shelfy-footer-coluna" aria-label="Explorar o Shelfy">
                    <h3>Explorar</h3>
                    <a href="<?= e(url('home/index')) ?>">
                        Início
                    </a>
                    <a href="<?= e(url('livro/index')) ?>">
                        Acervo
                    </a>
                    <a href="<?= e(url('estante/index')) ?>">
                        Minhas leituras
                    </a>
                    <a href="<?= e(url('estante/concluidos')) ?>">
                        Concluídos
                    </a>
                </nav>

                <!-- Evolução -->
                <nav class="shelfy-footer-coluna" aria-label="Minha jornada">
                    <h3>Minha jornada</h3>
                    <a href="<?= e(url('estatisticas/index')) ?>">
                        Estatísticas
                    </a>
                    <a href="<?= e(url('desafio/historico')) ?>">
                        Desafios
                    </a>
                    <a href="<?= e(url('questionario/index/inicial')) ?>">
                        Questionário
                    </a>
                </nav>

                <!-- Conta -->
                <nav class="shelfy-footer-coluna" aria-label="Minha conta">
                    <h3>Minha conta</h3>
                    <a href="<?= e(url('perfil/index')) ?>">
                        Meu perfil
                    </a>
                    <a href="#inicio-pagina">
                        Voltar ao topo
                    </a>
                </nav>
            </div>

            <!-- Faixa inferior -->
            <div class="shelfy-footer-inferior">
                <span>
                    &copy; <?= date('Y') ?> Shelfy.
                    Projeto educacional.
                </span>
                <span>
                    Feito para quem acredita no poder da leitura.
                </span>
            </div>
        </footer>
    </main>
  </div>

  <!-- Bootstrap 5 JS Bundle + Script do Shelfy -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= e(asset('js/app.js')) ?>"></script>
</body>

</html>