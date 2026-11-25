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
    }
?>