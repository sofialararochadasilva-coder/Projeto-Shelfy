<?php
namespace App\Models;

class Sequencia{
    public static function calcular(int $usuarioId): array{
        $pdo = Database::connect();
        // Busca os dias com atividade válida.
        $sql = "
            SELECT DATE(s.fim_em) AS dia
            FROM sessao_leitura s

            INNER JOIN leitura l
                ON s.id_leitura = l.id_leitura

            WHERE l.id_usuario = ?
              AND s.status = 'finalizada'
              AND s.fim_em IS NOT NULL
              AND DATE(s.fim_em) <= CURDATE()

            GROUP BY DATE(s.fim_em)
            HAVING SUM(s.duracao_segundos) >= 60
            UNION
            SELECT DATE(r.respondido_em) AS dia
            FROM resposta_desafio r
            WHERE r.id_usuario = ?
              AND DATE(r.respondido_em) <= CURDATE()

            ORDER BY dia DESC
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $usuarioId,
            $usuarioId
        ]);

        $datas = $stmt->fetchAll(\PDO::FETCH_COLUMN);
        // Organiza as datas para consulta.
        $dias = array_fill_keys($datas, true);
        // Usa a mesma data de referência do MySQL.
        $hoje = (string) $pdo
            ->query("SELECT CURDATE()")
            ->fetchColumn();
        $dataHoje = new \DateTimeImmutable($hoje);
        $ontem = $dataHoje
            ->modify('-1 day')
            ->format('Y-m-d');
        $atividadeHoje = isset($dias[$hoje]);
        // Se não houve atividade hoje nem ontem,
        // a sequência atual é zero.
        if (!$atividadeHoje && !isset($dias[$ontem])) {
            return [
                'dias' => 0,
                'atividade_hoje' => false,
                'total_dias_ativos' => count($dias)
            ];
        }
        // Começa a contagem de hoje ou de ontem.
        $data = $atividadeHoje
            ? $dataHoje
            : new \DateTimeImmutable($ontem);
        $sequencia = 0;
        // Conta os dias consecutivos.
        while (isset($dias[$data->format('Y-m-d')])) {
            $sequencia++;
            // Volta um dia no calendário.
            $data = $data->modify('-1 day');
        }
        return [
            'dias' => $sequencia,
            'atividade_hoje' => $atividadeHoje,
            'total_dias_ativos' => count($dias)
        ];
    }
}