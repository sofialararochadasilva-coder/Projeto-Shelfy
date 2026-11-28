<?php
namespace App\Models;

class AvaliacaoLivro{
    // Lista as avaliações de um livro.
    public static function listar(int $livroId): array{
        $sql = "SELECT
                    a.id_avaliacao_livro,
                    a.id_usuario,
                    a.nota,
                    a.comentario,
                    a.criado_em,
                    a.atualizado_em,
                    u.nome AS nome_usuario
                FROM avaliacao_livro a
                INNER JOIN usuario u
                    ON u.id_usuario = a.id_usuario
                WHERE a.id_livro = ?
                ORDER BY
                    COALESCE(
                        a.atualizado_em,
                        a.criado_em
                    ) DESC,
                    a.id_avaliacao_livro DESC";
        $stmt = Database::connect()->prepare($sql);
        $stmt->execute([$livroId]);
        return $stmt->fetchAll();
    }

    // Calcula a média e a quantidade de avaliações.
    public static function resumo(int $livroId): array{
        $sql = "SELECT
                    COUNT(*) AS quantidade,
                    AVG(nota) AS media
                FROM avaliacao_livro
                WHERE id_livro = ?";
        $stmt = Database::connect()->prepare($sql);
        $stmt->execute([$livroId]);
        $resultado = $stmt->fetch();
        return [
            'quantidade' => (int) $resultado['quantidade'],
            'media' => $resultado['media'] !== null
                ? (float) $resultado['media']
                : null
        ];
    }

    // Procura a avaliação do usuário conectado.
    public static function buscarDoUsuario(
        int $usuarioId,
        int $livroId
    ): ?array {
        $sql = "SELECT *
                FROM avaliacao_livro
                WHERE id_usuario = ?
                  AND id_livro = ?
                LIMIT 1";
        $stmt = Database::connect()->prepare($sql);
        $stmt->execute([$usuarioId, $livroId]);
        return $stmt->fetch() ?: null;
    }

    // Publica ou atualiza uma avaliação.
    public static function salvar(
        int $usuarioId,
        int $livroId,
        int $nota,
        ?string $comentario
    ): void {
        $sql = "INSERT INTO avaliacao_livro
                    (id_usuario, id_livro, nota, comentario)
                VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    nota = ?,
                    comentario = ?,
                    atualizado_em = NOW()";
        $stmt = Database::connect()->prepare($sql);
        $stmt->execute([
            $usuarioId,
            $livroId,
            $nota,
            $comentario,
            $nota,
            $comentario
        ]);
    }
}