<?php
namespace App\Models;

class User{
    // Lista todos os usuários cadastrados.
    public static function all(): array{
        return Database::connect()
            ->query(
                'SELECT id_usuario, nome, email
                 FROM usuario ORDER BY nome'
            )
            ->fetchAll();
    }

    // Busca um usuário pelo identificador.
    public static function find(int $id): ?array{
        $stmt = Database::connect()->prepare(
            'SELECT id_usuario, nome, email, tipo, foto_perfil
             FROM usuario WHERE id_usuario = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    // Verifica se um e-mail já está cadastrado.
    public static function emailExists(string $email): bool{
        $stmt = Database::connect()->prepare(
            'SELECT 1 FROM usuario WHERE email = ?'
        );
        $stmt->execute([$email]);
        return (bool) $stmt->fetchColumn();
    }

    // Busca os dados necessários para o login.
    public static function findByEmail(string $email): ?array{
        $stmt = Database::connect()->prepare(
            'SELECT id_usuario, nome, email, senha_hash, tipo, foto_perfil
             FROM usuario WHERE email = ?'
        );
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    // Cadastra um novo usuário.
    public static function create(
        string $nome,
        string $email,
        string $senha
    ): int {
        $senhaHash = password_hash(
            $senha,
            PASSWORD_DEFAULT
        );
        $stmt = Database::connect()->prepare(
            'INSERT INTO usuario (nome, email, senha_hash)
             VALUES (?, ?, ?)'
        );
        $stmt->execute([
            $nome,
            $email,
            $senhaHash
        ]);
        return (int) Database::connect()->lastInsertId();
    }

    // Verifica se outro usuário utiliza o e-mail.
    public static function emailEmUsoPorOutro(
        string $email,
        int $usuarioId
    ): bool {
        $sql = "SELECT 1
                FROM usuario
                WHERE email = ?
                  AND id_usuario <> ?
                LIMIT 1";
        $stmt = Database::connect()->prepare($sql);
        $stmt->execute([$email, $usuarioId]);
        return (bool) $stmt->fetchColumn();
    }

    // Atualiza nome e e-mail.
    public static function atualizarDados(
        int $usuarioId,
        string $nome,
        string $email
    ): void {
        $sql = "UPDATE usuario
                SET nome = ?, email = ?
                WHERE id_usuario = ?";
        $stmt = Database::connect()->prepare($sql);
        $stmt->execute([
            $nome,
            $email,
            $usuarioId
        ]);
    }

    // Confere a senha atual do usuário.
    public static function verificarSenha(
        int $usuarioId,
        string $senha
    ): bool {
        $sql = "SELECT senha_hash
                FROM usuario
                WHERE id_usuario = ?";
        $stmt = Database::connect()->prepare($sql);
        $stmt->execute([$usuarioId]);
        $hash = $stmt->fetchColumn();
        if (!is_string($hash)) {
            return false;
        }
        return password_verify($senha, $hash);
    }

    // Armazena uma nova senha de maneira segura.
    public static function atualizarSenha(
        int $usuarioId,
        string $novaSenha
    ): void {
        $hash = password_hash(
            $novaSenha,
            PASSWORD_DEFAULT
        );
        $sql = "UPDATE usuario
                SET senha_hash = ?
                WHERE id_usuario = ?";
        $stmt = Database::connect()->prepare($sql);
        $stmt->execute([$hash, $usuarioId]);
    }

    // Atualiza a foto de perfil do usuário.
    public static function atualizarFoto( int $usuarioId, string $nomeArquivo): void {
        $sql = "UPDATE usuario
                SET foto_perfil = ?
                WHERE id_usuario = ?";
        $stmt = Database::connect()->prepare($sql);
        $stmt->execute([
            $nomeArquivo,
            $usuarioId
        ]);
    }
}
