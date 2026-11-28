<?php
namespace App\Models;

class Sabedoria{
    // Quantidade de pontos por resposta correta.
    public const PONTOS_POR_ACERTO = 50;
    public static function resumo(int $usuarioId): array{
        $sql = "SELECT
                    COUNT(*) AS respondidos,
                    COALESCE(
                        SUM(
                            CASE
                                WHEN r.alternativa_marcada =
                                     d.resposta_correta
                                THEN 1
                                ELSE 0
                            END
                        ), 0
                    ) AS acertos
                FROM resposta_desafio r
                INNER JOIN desafio d
                    ON r.id_desafio = d.id_desafio
                WHERE r.id_usuario = ?";
        $stmt = Database::connect()->prepare($sql);
        $stmt->execute([$usuarioId]);
        $resultado = $stmt->fetch();
        $respondidos = (int) $resultado['respondidos'];
        $acertos = (int) $resultado['acertos'];
        return [
            'respondidos' => $respondidos,
            'acertos' => $acertos,
            'erros' => $respondidos - $acertos,
            'pontos' => $acertos * self::PONTOS_POR_ACERTO,
            'pontos_por_acerto' => self::PONTOS_POR_ACERTO
        ];
    }
}