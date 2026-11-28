<?php
namespace App\Models;

class Desafio{
    // Busca o desafio disponível hoje.
    public static function doDia(): ?array{
        $sql = "SELECT *
                FROM desafio
                WHERE data_desafio = CURDATE()
                ORDER BY id_desafio DESC
                LIMIT 1";

        $stmt = Database::connect()->query($sql);
        return $stmt->fetch() ?: null;
    }

    // Verifica se o usuário já respondeu.
    public static function respostaDoUsuario(
        int $usuarioId,
        int $desafioId
    ): ?array {
        $sql = "SELECT
                    r.alternativa_marcada,
                    d.resposta_correta,
                    d.explicacao
                FROM resposta_desafio r
                INNER JOIN desafio d
                    ON r.id_desafio = d.id_desafio
                WHERE r.id_usuario = ?
                  AND r.id_desafio = ?
                LIMIT 1";
        $stmt = Database::connect()->prepare($sql);
        $stmt->execute([$usuarioId, $desafioId]);
        return $stmt->fetch() ?: null;
    }

    // Registra a resposta escolhida.
    public static function registrarResposta(
        int $usuarioId,
        int $desafioId,
        string $alternativa
    ): bool {
        $sql = "INSERT INTO resposta_desafio
                (id_usuario, id_desafio, alternativa_marcada)
                VALUES (?, ?, ?)";

        $stmt = Database::connect()->prepare($sql);
        try {
            return $stmt->execute([
                $usuarioId,
                $desafioId,
                $alternativa
            ]);
        } catch (\PDOException $erro) {
            // Resposta já cadastrada.
            if ((int) ($erro->errorInfo[1] ?? 0) === 1062) {
                return false;
            }
            throw $erro;
        }
    }

    public static function historicoPorUsuario(int $usuarioId): array {
        $sql = "SELECT
                    r.id_resposta_desafio,
                    r.alternativa_marcada,
                    r.respondido_em,
                    d.id_desafio,
                    d.enunciado,
                    d.alternativa_a,
                    d.alternativa_b,
                    d.alternativa_c,
                    d.alternativa_d,
                    d.resposta_correta,
                    d.explicacao,
                    d.tema,
                    d.dificuldade
                FROM resposta_desafio r
                INNER JOIN desafio d
                    ON r.id_desafio = d.id_desafio
                WHERE r.id_usuario = ?
                ORDER BY
                    r.respondido_em DESC,
                    r.id_resposta_desafio DESC";
        $stmt = Database::connect()->prepare($sql);
        $stmt->execute([$usuarioId]);
        return $stmt->fetchAll();
    }
}