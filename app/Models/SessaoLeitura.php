<?php
namespace App\Models;

class SessaoLeitura{
    // Registra um intervalo de leitura no banco.
    public static function registrarIntervalo(
        int $usuarioId,
        int $livroId,
        int $segundos
    ): bool {

        // Aceita intervalos de até 10 segundos.
        if ($segundos < 1 || $segundos > 10) {
            return false;
        }

        $sql = "INSERT INTO sessao_leitura
                (id_leitura, inicio_em, fim_em,
                 duracao_segundos, status)
                SELECT
                    id_leitura,
                    DATE_SUB(NOW(), INTERVAL ? SECOND),
                    NOW(),
                    ?,
                    'finalizada'
                FROM leitura
                WHERE id_usuario = ?
                AND id_livro = ?";
        $stmt = Database::connect()->prepare($sql);
        $stmt->execute([
            $segundos,
            $segundos,
            $usuarioId,
            $livroId
        ]);

        return $stmt->rowCount() > 0;
    }
    // Calcula o tempo total de leitura.
    public static function tempoTotal(
        int $usuarioId,
        int $livroId
    ): int {
        $sql = "SELECT
                    COALESCE(
                        SUM(sessao_leitura.duracao_segundos),
                        0
                    )

                FROM sessao_leitura

                INNER JOIN leitura
                    ON sessao_leitura.id_leitura =
                       leitura.id_leitura

                WHERE leitura.id_usuario = ?
                AND leitura.id_livro = ?
                AND sessao_leitura.status = 'finalizada'";

        $stmt = Database::connect()->prepare($sql);
        $stmt->execute([
            $usuarioId,
            $livroId
        ]);
        return (int) $stmt->fetchColumn();
    }

    public static function registrarIntervaloSeguro(
        int $usuarioId,
        int $livroId,
        int $segundos,
        string $chaveEnvio
    ): bool {

        // Cada intervalo deve ter entre 1 e 10 segundos.
        if ($segundos < 1 || $segundos > 10) {
            return false;
        }

        // A chave deve ter 32 caracteres hexadecimais.
        if (!preg_match(
            '/\A[a-f0-9]{32}\z/',
            $chaveEnvio
        )) {
            return false;
        }

        $pdo = Database::connect();

        // Verifica se a leitura pertence ao usuário.
        $consulta = $pdo->prepare(
            "SELECT id_leitura
            FROM leitura
            WHERE id_usuario = ?
            AND id_livro = ?
            LIMIT 1"
        );
        $consulta->execute([$usuarioId, $livroId]);
        $leituraId = $consulta->fetchColumn();
        if (!$leituraId) {
            return false;
        }

        // Insere o intervalo apenas uma vez.
        $sql = "INSERT INTO sessao_leitura
                (
                    id_leitura,
                    inicio_em,
                    fim_em,
                    duracao_segundos,
                    status,
                    chave_envio
                )
                VALUES
                (
                    ?,
                    DATE_SUB(NOW(), INTERVAL ? SECOND),
                    NOW(),
                    ?,
                    'finalizada',
                    ?
                )
                ON DUPLICATE KEY UPDATE
                    chave_envio = chave_envio";

        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            (int) $leituraId,
            $segundos,
            $segundos,
            $chaveEnvio
        ]);
    }

}
