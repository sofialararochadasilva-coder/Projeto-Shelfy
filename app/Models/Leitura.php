<?php
namespace App\Models;

class Leitura {
    // Registra o início da leitura de um livro
    public static function iniciar(
        int $usuarioId,
        int $livroId
    ): void {

        $pdo = Database::connect();

        // Verifica se o usuário já começou esse livro
        $sql = "SELECT id_leitura
                FROM leitura
                WHERE id_usuario = ?
                AND id_livro = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$usuarioId, $livroId]);

        // Se já existe, não cadastra novamente
        if ($stmt->fetchColumn() !== false) {
            return;
        }

        // Registra o livro na estante
        $sql = "INSERT INTO leitura
                (id_usuario, id_livro)
                VALUES (?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$usuarioId, $livroId]);
    }

    // Lista os livros da estante do usuário
    public static function listarPorUsuario(int $usuarioId): array {
        $sql = "SELECT
                    leitura.id_leitura,
                    leitura.status,
                    leitura.progresso_percentual,
                    leitura.posicao_texto,
                    livro.id_livro,
                    livro.titulo,
                    livro.autor,
                    livro.genero,
                    livro.capa_url
                FROM leitura
                INNER JOIN livro
                    ON leitura.id_livro = livro.id_livro
                WHERE leitura.id_usuario = ?
                ORDER BY leitura.iniciado_em DESC";

        $stmt = Database::connect()->prepare($sql);

        $stmt->execute([$usuarioId]);

        return $stmt->fetchAll();
    }

    public static function atualizarProgresso(
        int $usuarioId,
        int $livroId,
        int $percentual
    ): void {

        // Garante um percentual entre 0 e 100
        $percentual = max(0, min(100, $percentual));

        // Define o status da leitura
        $status = $percentual === 100
            ? 'concluido'
            : 'em_andamento';

        // Atualiza a leitura do usuário
        $sql = "UPDATE leitura
                SET progresso_percentual = ?,
                    status = ?,
                    concluido_em = CASE
                        WHEN ? = 100
                        THEN COALESCE(concluido_em, NOW())
                        ELSE NULL
                    END
                WHERE id_usuario = ?
                AND id_livro = ?";

        $stmt = Database::connect()->prepare($sql);

        $stmt->execute([ $percentual, $status, $percentual, $usuarioId, $livroId ]);
    }

    public static function buscarPorUsuarioLivro( int $usuarioId, int $livroId): ?array{
        $sql = "SELECT id_leitura, posicao_texto, status
                FROM leitura
                WHERE id_usuario = ?
                AND id_livro = ?";
        $stmt = Database::connect()->prepare($sql);
        $stmt->execute([$usuarioId, $livroId]);
        return $stmt->fetch() ?: null;
    }

    // Salva a posição onde o usuário parou.
    public static function salvarPosicao( int $usuarioId, int $livroId, int $posicao): void {

        $sql = "UPDATE leitura
                SET posicao_texto = ?
                WHERE id_usuario = ?
                AND id_livro = ?";

        $stmt = Database::connect()->prepare($sql);

        $stmt->execute([
            $posicao,
            $usuarioId,
            $livroId
        ]);
    }
    
    public static function concluir(
        int $usuarioId,
        int $livroId
    ): bool {
        $sql = "UPDATE leitura
                SET
                    status = 'concluido',
                    progresso_percentual = 100,
                    concluido_em = NOW()
                WHERE id_usuario = ?
                AND id_livro = ?
                AND status <> 'concluido'";
        $stmt = Database::connect()->prepare($sql);
        $stmt->execute([
            $usuarioId,
            $livroId
        ]);
        return $stmt->rowCount() > 0;
    }
}
