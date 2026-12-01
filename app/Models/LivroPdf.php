<?php
namespace App\Models;

class LivroPdf{
    public static function cadastrar(
        string $titulo,
        string $autor,
        string $genero,
        string $sinopse,
        ?string $capaUrl,
        string $nomePdf
    ): int {

        $sql = "INSERT INTO livro
                (titulo, autor, genero, sinopse,
                 texto_livro, capa_url, pdf_arquivo)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $pdo = Database::connect();
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $titulo,
            $autor,
            $genero,
            $sinopse,
            '',
            $capaUrl,
            $nomePdf
        ]);
        return (int) $pdo->lastInsertId();
    }
}