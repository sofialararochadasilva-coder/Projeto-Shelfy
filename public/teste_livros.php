<?php

require_once __DIR__ . '/../app/Models/Database.php';
require_once __DIR__ . '/../app/Models/Livro.php';

try {
    $modeloLivro = 'App\\Models\\Livro';
    $livros = $modeloLivro::all();

    echo "<h2>Teste da biblioteca Shelfy</h2>";

    echo "Livros cadastrados: " . count($livros);

    foreach ($livros as $livro) {
        echo "<p>";
        echo htmlspecialchars($livro['titulo']);
        echo " - ";
        echo htmlspecialchars($livro['autor']);
        echo "</p>";
    }

} catch (PDOException $erro) {
    error_log($erro->getMessage());
    echo "Erro ao consultar os livros.";
}