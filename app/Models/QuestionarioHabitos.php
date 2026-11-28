<?php
namespace App\Models;

class QuestionarioHabitos{
    // Busca o questionário de determinada etapa.
    public static function buscar(
        int $usuarioId,
        string $etapa
    ): ?array {
        $sql = "SELECT *
                FROM questionario_habitos
                WHERE id_usuario = ?
                AND etapa = ?
                LIMIT 1";
        $stmt = Database::connect()->prepare($sql);
        $stmt->execute([$usuarioId, $etapa]);
        return $stmt->fetch() ?: null;
    }

    // Registra as respostas no banco de dados.
    public static function salvar(
        int $usuarioId,
        string $etapa,
        array $dados
    ): bool {
        $sql = "INSERT INTO questionario_habitos
                (
                    id_usuario,
                    etapa,
                    dias_leitura_semana,
                    minutos_leitura_dia,
                    dificuldade_concentracao,
                    motivacao_leitura,
                    minutos_redes_sociais,
                    genero_preferido
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = Database::connect()->prepare($sql);
        try {
            return $stmt->execute([
                $usuarioId,
                $etapa,
                $dados['dias_leitura_semana'],
                $dados['minutos_leitura_dia'],
                $dados['dificuldade_concentracao'],
                $dados['motivacao_leitura'],
                $dados['minutos_redes_sociais'],
                $dados['genero_preferido']
            ]);
        } catch (\PDOException $erro) {
            // Impede duplicação caso exista
            // uma chave UNIQUE para usuário e etapa.
            if ((int) ($erro->errorInfo[1] ?? 0) === 1062) {
                return false;
            }
            throw $erro;
        }
    }
}