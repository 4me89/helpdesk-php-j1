<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/database.php';

use App\Database\Database;

echo "=== Test de connexion BDD ===\n";

try {
    $pdo = Database::getConnection();
    echo "[OK] Connexion reussie.\n";
} catch (Exception $e) {
    echo "[ERREUR] " . $e->getMessage() . "\n";
    exit(1);
}

$tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
echo "[OK] Tables trouvees : " . implode(', ', $tables) . "\n";

echo "\n=== Test FK ===\n";
try {
    $pdo->exec("INSERT INTO tickets (title, description, user_id) VALUES ('test', 'test desc', 99999)");
    echo "[ERREUR] La FK n'a pas bloque l'insertion.\n";
} catch (PDOException $e) {
    echo "[OK] FK bloque l'insertion avec user inexistant.\n";
}

echo "\nTests termines.\n";
