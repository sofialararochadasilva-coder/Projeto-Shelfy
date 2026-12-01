<!-- CABEÇALHO DO ACERVO -->
<header class="shelfy-acervo-cabecalho">
    <p class="shelfy-acervo-etiqueta">
        EXPLORE SEU REINO
    </p>
    <h1>Biblioteca Shelfy</h1>
    <p>
        Histórias para descobrir, mundos para explorar.
        Encontre sua próxima aventura literária!
    </p>
</header>

<?php if (($_SESSION['usuario_tipo'] ?? '') === 'admin'): ?>

    <a href="<?= e(url('pdf/create')) ?>"
       class="btn mb-3"
       style="background: #24483E; color: white;">

        <i class="bi bi-file-earmark-pdf"></i>
        Cadastrar PDF

    </a>

<?php endif; ?>

<div class="container py-5">
    <!-- Formulário de pesquisa do acervo -->
    <form method="GET" action="<?= e(BASE_URL . '/public/index.php') ?>" class="row g-3 align-items-end mb-4 shelfy-acervo-filtros">
        <!-- Mantém a rota no nosso sistema MVC -->
        <input type="hidden" name="url" value="livro/index">
        <!-- Pesquisa por título ou autor -->
        <div class="col-12 col-md-6">
            <label for="busca" class="form-label">
                Pesquisar livros
            </label>
            <input type="search" id="busca" name="busca" class="form-control" placeholder="Digite o título ou autor..." maxlength="100" value="<?= e($busca) ?>" >
        </div>

        <!-- Filtro por gênero -->
        <div class="col-12 col-md-3">
            <label for="genero" class="form-label">
                Gênero literário
            </label>
            <select id="genero" name="genero" class="form-select">
                <option value="">
                    Todos os gêneros
                </option>
                <?php foreach ($generos as $genero): ?>
                    <option
                        value="<?= e($genero) ?>"
                        <?= $generoSelecionado === $genero
                            ? 'selected'
                            : '' ?>>
                        <?= e($genero) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Botões -->
        <div class="col-12 col-md-3">
            <button type="submit" class="btn btn-success">
                Pesquisar
            </button>
            <a href="<?= e(url('livro/index')) ?>" class="btn btn-outline-secondary">
                Limpar
            </a>
        </div>
    </form>
    <?php if (empty($livros)): ?>
        <div class="alert alert-info">
            Livro não encontrado.
        </div>
    <?php else: ?>
        <div class="row g-4">
                <div class="col-md-4">              
                    <section class="shelfy-acervo-listagem">
                        <div class="shelfy-acervo-listagem-topo">
                            <h2>Livros do reino</h2>
                            <span><?= count($livros) ?> livros encontrados</span>
                        </div>
                        <?php if (empty($livros)): ?>
                            <p>Nenhum livro encontrado.</p>
                        <?php else: ?>
                            <div class="shelfy-acervo-grid">
                                <?php foreach ($livros as $livro): ?>
                                    <?php $id = (int) $livro['id_livro']; $capa = $livro['capa_url'] ?? '';
                                    $temCapa = filter_var($capa, FILTER_VALIDATE_URL)
                                        && in_array(
                                            strtolower((string) parse_url($capa, PHP_URL_SCHEME)),
                                            ['http', 'https'],
                                            true
                                        );
                                    ?>
                                    <article class="shelfy-acervo-card">
                                        <!-- Capa -->
                                        <div class="shelfy-acervo-capa">
                                            <?php if ($temCapa): ?>
                                                <img src="<?= e($capa) ?>"
                                                    alt="Capa do livro"
                                                    loading="lazy">

                                            <?php else: ?>
                                                <div class="shelfy-acervo-capa-generica">
                                                    <small><?= e($livro['genero']) ?></small>
                                                    <span class="shelfy-acervo-simbolo">✦</span>
                                                    <strong><?= e($livro['titulo']) ?></strong>
                                                    <small><?= e($livro['autor']) ?></small>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <!-- Informações -->
                                        <div class="shelfy-acervo-info">
                                            <span class="shelfy-acervo-genero">
                                                <?= e($livro['genero']) ?>
                                            </span>
                                            <h3><?= e($livro['titulo']) ?></h3>
                                            <p class="shelfy-acervo-autor">
                                                <?= e($livro['autor']) ?>
                                            </p>
                                            <p class="shelfy-acervo-sinopse">
                                                <?= e($livro['sinopse']) ?>
                                            </p>
                                            <!-- Botões -->
                                            <div class="shelfy-acervo-acoes">
                                                <a href="<?= e(url('livro/ler/' . $id)) ?>"
                                                class="btn btn-shelfy shelfy-acervo-botao">
                                                    Ler livro
                                                </a>
                                                <a href="<?= e(url('avaliacao/livro/' . $id)) ?>"
                                                class="btn btn-outline-shelfy shelfy-acervo-botao">
                                                    Avaliações
                                                </a>
                                                <?php if (isset($_SESSION['usuario_id'])): ?>
                                                    <form method="POST"
                                                        action="<?= e(url('estante/adicionar/' . $id)) ?>"
                                                        class="shelfy-acervo-estante">
                                                        <input type="hidden" name="csrf"
                                                            value="<?= e($csrf) ?>">
                                                        <button class="btn btn-outline-shelfy"
                                                                type="submit">
                                                            Adicionar à minha estante
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                            <!-- Opções do administrador -->
                                            <?php if (($_SESSION['usuario_tipo'] ?? '') === 'admin'): ?>
                                                <div class="shelfy-acervo-admin">
                                                    <a href="<?= e(url('livro/edit/' . $id)) ?>">
                                                        Editar
                                                    </a>
                                                    <a href="<?= e(url('livro/confirmDelete/' . $id)) ?>">
                                                        Excluir
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </section>
                </div>
        </div>
    <?php endif; ?>
</div>