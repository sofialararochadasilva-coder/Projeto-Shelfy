
<?php
die("TESTE NOVO - Arquivo: " . __FILE__);

require_once __DIR__ . '/../app/Models/Database.php';
require_once __DIR__ . '/../app/Models/User.php';

use App\Models\User;
use App\Models\Database;

// Descobre qual arquivo contém a classe User
$classe = new ReflectionClass(User::class);

echo "Arquivo carregado: ";
echo htmlspecialchars($classe->getFileName());

echo "<hr>";

try {
    // Consulta diretamente a tabela usuario
    $pdo = Database::connect();

    $resultado = $pdo->query(
        "SELECT COUNT(*) FROM usuario"
    );

    echo "Consulta direta: OK";
    echo "<br>Usuários: " . $resultado->fetchColumn();

    echo "<hr>";

    // Consulta utilizando a classe User
    $usuarios = User::all();

    echo "Model User: OK";
    echo "<br>Usuários: " . count($usuarios);

} catch (PDOException $erro) {
    echo "Erro: ";
    echo htmlspecialchars($erro->getMessage());
}
