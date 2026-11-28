<?php
namespace App\Models;

class Castelo{
    public static function calcular(int $tempoSegundos): array{
        // Impede valores negativos.
        $tempoSegundos = max(0, $tempoSegundos);

        // Níveis de evolução do reino.
        $niveis = [
            [
                'numero' => 1,
                'nome' => 'Cabana do Aprendiz',
                'tempo_minimo' => 0,
                'visual' => 'nivel_01'
            ],
            [
                'numero' => 2,
                'nome' => 'Vila dos Livros',
                'tempo_minimo' => 1800,
                'visual' => 'nivel_02'
            ],
            [
                'numero' => 3,
                'nome' => 'Torre do Conhecimento',
                'tempo_minimo' => 7200,
                'visual' => 'nivel_03'
            ],
            [
                'numero' => 4,
                'nome' => 'Fortaleza Literária',
                'tempo_minimo' => 18000,
                'visual' => 'nivel_04'
            ],
            [
                'numero' => 5,
                'nome' => 'Castelo da Sabedoria',
                'tempo_minimo' => 36000,
                'visual' => 'nivel_05'
            ]
        ];

        // Descobre o nível alcançado.
        $indiceAtual = 0;

        foreach ($niveis as $indice => $nivel) {
            if ($tempoSegundos >= $nivel['tempo_minimo']) {
                $indiceAtual = $indice;
            }
        }

        $atual = $niveis[$indiceAtual];
        $proximo = $niveis[$indiceAtual + 1] ?? null;

        // Calcula quanto falta para evoluir.
        if ($proximo !== null) {
            $faltam = max(
                0,
                $proximo['tempo_minimo'] - $tempoSegundos
            );

            $duracaoNivel = $proximo['tempo_minimo']
                - $atual['tempo_minimo'];

            $tempoNoNivel = $tempoSegundos
                - $atual['tempo_minimo'];

            $progresso = (int) floor(
                ($tempoNoNivel / $duracaoNivel) * 100
            );
        } else {
            $faltam = 0;
            $progresso = 100;
        }

        return [
            'nivel' => $atual['numero'],
            'nome' => $atual['nome'],
            'visual' => $atual['visual'],
            'tempo_total' => $tempoSegundos,
            'progresso' => $progresso,
            'proximo_nome' => $proximo['nome'] ?? null,
            'faltam_segundos' => $faltam
        ];
    }
}
