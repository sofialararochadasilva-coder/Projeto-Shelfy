<?php
    namespace App\Models;

    class Livro{
        // Lista todos os livros cadastrados.
        public static function all(): array{
            $sql = "SELECT * FROM livro ORDER BY titulo";
            $stmt = Database::connect()->query($sql);
            return $stmt->fetchAll();
        }

        // Busca um livro pelo seu identificador.
        public static function find(int $id): ?array{
            $sql = "SELECT * FROM livro WHERE id_livro = ?";
            $stmt = Database::connect()->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->fetch() ?: null;
        }

        public static function create(
            string $titulo,
            string $autor,
            string $genero,
            string $sinopse,
            string $textoLivro,
            ?string $capaUrl = null
        ): int {
            $sql = "INSERT INTO livro
                    (titulo, autor, genero, sinopse, texto_livro, capa_url)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $pdo = Database::connect();

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $titulo,
                $autor,
                $genero,
                $sinopse,
                $textoLivro,
                $capaUrl
            ]);

            return (int) $pdo->lastInsertId();
        }

        public static function update(int $id, string $titulo, string $autor, string $genero, string $sinopse, string $textoLivro, ?string $capaUrl = null): bool {
            $sql = "UPDATE livro SET
                        titulo = ?,
                        autor = ?,
                        genero = ?,
                        sinopse = ?,
                        texto_livro = ?,
                        capa_url = ?
                    WHERE id_livro = ?";

            $pdo = Database::connect();

            $stmt = $pdo->prepare($sql);

            return $stmt->execute([
                $titulo,
                $autor,
                $genero,
                $sinopse,
                $textoLivro,
                $capaUrl,
                $id
            ]);
        }
        public static function delete(int $id): bool{
            $sql = "DELETE FROM livro WHERE id_livro = ?";
            $pdo = Database::connect();
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->rowCount() > 0;
        }

        // Pesquisa livros por título, autor e gênero.
        public static function filtrar(string $busca = '', string $genero = ''): array {
            $sql = "SELECT *
                    FROM livro
                    WHERE 1 = 1";
            $parametros = [];

            // Filtra pelo título ou autor.
            if ($busca !== '') {
                $sql .= " AND (
                    titulo LIKE ?
                    OR autor LIKE ?
                )";
                $parametros[] = '%' . $busca . '%';
                $parametros[] = '%' . $busca . '%';
            }

            // Filtra pelo gênero literário.
            if ($genero !== '') {
                $sql .= " AND genero = ?";
                $parametros[] = $genero;
            }

            // Organiza alfabeticamente.
            $sql .= " ORDER BY titulo ASC";
            $stmt = Database::connect()->prepare($sql);
            $stmt->execute($parametros);
            return $stmt->fetchAll();
        }

        // Recupera os gêneros existentes no acervo.
        public static function generosDisponiveis(): array{
            $sql = "SELECT DISTINCT genero
                    FROM livro
                    WHERE genero IS NOT NULL
                    AND TRIM(genero) <> ''
                    ORDER BY genero ASC";
            $stmt = Database::connect()->query($sql);
            return $stmt->fetchAll(\PDO::FETCH_COLUMN);
        }
    }
?>