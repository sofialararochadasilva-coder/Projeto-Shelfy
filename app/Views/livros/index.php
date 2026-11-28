<div class="container py-5">
    <!-- Formulário de pesquisa do acervo -->
    <form method="GET"
        action="<?= e(BASE_URL . '/public/index.php') ?>"
        class="row g-3 align-items-end mb-4">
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
            Nenhum livro encontrado com os filtros informados.
            <p class="mb-0 mt-2">
                Tente pesquisar outro título,
                autor ou gênero literário.
            </p>
        </div>
    <?php endif; ?>

    <h1 class="mb-3">
        <?= e($title) ?>
    </h1>
    <p class="text-muted mb-4">
        Explore os livros disponíveis no Shelfy!
    </p>
    <?php if (empty($livros)): ?>
        <div class="alert alert-info">
            Nenhum livro cadastrado ainda.
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($livros as $livro): ?>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">
                                <?= e($livro['titulo']) ?>
                            </h5>
                            <h6 class="card-subtitle mb-3 text-muted">
                                <?= e($livro['autor']) ?>
                            </h6>
                            <p class="card-text">
                                <?= e($livro['sinopse']) ?>
                            </p>
                            <span class="badge #24483E">
                                <?= e($livro['genero']) ?>
                            </span>
                            <div class="mt-3">
                                <a href="<?= e(url('livro/ler/' . (int) $livro['id_livro'])) ?>" class="btn 24483E btn-sm"> Ler livro </a>
                                <a href="<?= e(url('avaliacao/livro/' . (int) $livro['id_livro'])) ?>" class="btn 24483E btn-sm">
                                    <i class="bi bi-star"></i>
                                    Avaliações
                                </a>                                
                            </div>
                            <?php if (!empty($_SESSION['usuario_id'])): ?>
                                <form method="POST" action="<?= e(url('estante/adicionar/' . (int) $livro['id_livro'])) ?>"
                                    class="mt-2">
                                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                    <button type="submit" class="btn btn-outline-success btn-sm">
                                        Adicionar à minha estante
                                    </button>
                                </form>
                            <?php endif; ?>
                            <?php if (($_SESSION['usuario_tipo'] ?? '') === 'admin'): ?>
                                <div class="mt-3">
                                    <a class="btn btn-outline-danger btn-sm" href="<?= e(url( 'livro/confirmDelete/' . (int) $livro['id_livro'])) ?>">
                                        Excluir livro
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>