<?php
namespace App\Models;

class Estatistica{
    // Recupera os números gerais do leitor.
    public static function resumo(int $usuarioId): array{
        $pdo = Database::connect();

        // Conta os livros iniciados e concluídos.
        $sql = "SELECT
                    COUNT(*) AS iniciados,
                    COALESCE(
                        SUM(CASE
                            WHEN status = 'concluido' THEN 1
                            ELSE 0
                        END), 0
                    ) AS concluidos
                FROM leitura
                WHERE id_usuario = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$usuarioId]);

        $livros = $stmt->fetch();

        // Soma o tempo de leitura e os dias ativos.
        $sql = "SELECT
                    COALESCE(
                        SUM(s.duracao_segundos), 0
                    ) AS total_segundos,

                    COUNT(
                        DISTINCT DATE(s.fim_em)
                    ) AS dias_ativos

                FROM sessao_leitura s

                INNER JOIN leitura l
                    ON s.id_leitura = l.id_leitura

                WHERE l.id_usuario = ?
                  AND s.status = 'finalizada'";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$usuarioId]);

        $tempo = $stmt->fetch();
        return [
            'iniciados' => (int) $livros['iniciados'],
            'concluidos' => (int) $livros['concluidos'],
            'total_segundos' => (int) $tempo['total_segundos'],
            'dias_ativos' => (int) $tempo['dias_ativos']
        ];
    }

    // Mostra quanto tempo o usuário dedicou a cada livro.
    public static function tempoPorLivro(
        int $usuarioId
    ): array {
        $sql = "SELECT
                    b.id_livro,
                    b.titulo,

                    COALESCE(
                        SUM(s.duracao_segundos), 0
                    ) AS total_segundos

                FROM leitura l

                INNER JOIN livro b
                    ON l.id_livro = b.id_livro

                LEFT JOIN sessao_leitura s
                    ON s.id_leitura = l.id_leitura
                   AND s.status = 'finalizada'

                WHERE l.id_usuario = ?
                GROUP BY b.id_livro, b.titulo
                ORDER BY total_segundos DESC";

        $stmt = Database::connect()->prepare($sql);
        $stmt->execute([$usuarioId]);
        return $stmt->fetchAll();
    }
}