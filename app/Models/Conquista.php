<?php
namespace App\Models;

class Conquista{
    public static function listar(int $usuarioId): array{
        // Dados que o Shelfy já calcula.
        $estatisticas = Estatistica::resumo($usuarioId);
        $sabedoria = Sabedoria::resumo($usuarioId);
        $dados = [
            'tempo' => (int) (
                $estatisticas['total_segundos'] ?? 0
            ),
            'livros' => (int) (
                $estatisticas['concluidos'] ?? 0
            ),
            'desafios' => (int) (
                $sabedoria['respondidos'] ?? 0
            )
        ];

        // Conquistas disponíveis no reino.
        $metas = [
            [
                'codigo' => 'primeiras_paginas',
                'titulo' => 'Primeiras páginas',
                'descricao' => 'Acumule 10 minutos de leitura.',
                'icone' => '⏳',
                'tipo' => 'tempo',
                'meta' => 600
            ],
            [
                'codigo' => 'guardiao_tempo',
                'titulo' => 'Guardião do tempo',
                'descricao' => 'Acumule 30 minutos de leitura.',
                'icone' => '⌛',
                'tipo' => 'tempo',
                'meta' => 1800
            ],
            [
                'codigo' => 'primeiro_livro',
                'titulo' => 'Primeira conquista literária',
                'descricao' => 'Conclua seu primeiro livro.',
                'icone' => '📖',
                'tipo' => 'livros',
                'meta' => 1
            ],
            [
                'codigo' => 'estante_ouro',
                'titulo' => 'Estante de ouro',
                'descricao' => 'Conclua 3 livros.',
                'icone' => '📚',
                'tipo' => 'livros',
                'meta' => 3
            ],
            [
                'codigo' => 'primeiro_desafio',
                'titulo' => 'Mente curiosa',
                'descricao' => 'Responda seu primeiro desafio.',
                'icone' => '🧠',
                'tipo' => 'desafios',
                'meta' => 1
            ],
            [
                'codigo' => 'sabio_reino',
                'titulo' => 'Sábio do reino',
                'descricao' => 'Responda 5 desafios diários.',
                'icone' => '✨',
                'tipo' => 'desafios',
                'meta' => 5
            ]
        ];

        $conquistas = [];

        foreach ($metas as $meta) {
            $tipo = $meta['tipo'];
            $valor = max(0, $dados[$tipo]);
            $percentual = min( 100, (int) round(($valor / $meta['meta']) * 100));
            $desbloqueada = $valor >= $meta['meta'];

            // Apresenta o tempo em minutos e segundos.
            if ($tipo === 'tempo') {
                $valorExibicao = sprintf(
                    '%dmin%02ds',
                    intdiv($valor, 60),
                    $valor % 60
                );
                $metaExibicao = sprintf(
                    '%d minutos',
                    intdiv($meta['meta'], 60)
                );

            } else {
                $valorExibicao = (string) $valor;
                $metaExibicao = (string) $meta['meta'];
            }
            $conquistas[] = [
                'codigo' => $meta['codigo'],
                'titulo' => $meta['titulo'],
                'descricao' => $meta['descricao'],
                'icone' => $meta['icone'],
                'tipo' => $tipo,
                'meta' => $meta['meta'],
                'valor' => $valor,
                'percentual' => $percentual,
                'desbloqueada' => $desbloqueada,
                'valor_exibicao' => $valorExibicao,
                'meta_exibicao' => $metaExibicao
            ];
        }
        return $conquistas;
    }
}