<?php
namespace App\Models;

class User
{
    // Lista todos os usuários cadastrados.
    public static function all(): array
    {
        return Database::connect()
            ->query(
                'SELECT id_usuario, nome, email
                 FROM usuario ORDER BY nome'
            )
            ->fetchAll();
    }

    // Busca um usuário pelo identificador.
    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id_usuario, nome, email, tipo
             FROM usuario WHERE id_usuario = ?'
        );

        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    // Verifica se um e-mail já está cadastrado.
    public static function emailExists(string $email): bool
    {
        $stmt = Database::connect()->prepare(
            'SELECT 1 FROM usuario WHERE email = ?'
        );

        $stmt->execute([$email]);

        return (bool) $stmt->fetchColumn();
    }

    // Busca os dados necessários para o login.
    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id_usuario, nome, email, senha_hash, tipo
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
}
