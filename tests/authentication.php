<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/database.php';

use App\Database\Database;
use App\Repositories\UserRepository;
use App\Services\AuthService;

$pdo = Database::getConnection();
$userRepo = new UserRepository();
$authService = new AuthService($userRepo);

$pdo->beginTransaction();

try {
    echo "=== Test authentification ===\n";

    $hash = password_hash('TestPass123!', PASSWORD_DEFAULT);
    $pdo->exec("INSERT INTO users (firstname, lastname, email, password, role)
                VALUES ('Auth', 'Test', 'auth-test@test.fr', '$hash', 'user')");

    // Connexion valide
    $user = $authService->authenticate('auth-test@test.fr', 'TestPass123!');
    if ($user !== null) {
        echo "[OK] Connexion reussie.\n";
    } else {
        echo "[ERREUR] Connexion refusee.\n";
    }

    // Mauvais mot de passe
    $user = $authService->authenticate('auth-test@test.fr', 'mauvais');
    if ($user === null) {
        echo "[OK] Mauvais mot de passe refuse.\n";
    } else {
        echo "[ERREUR] Mauvais mot de passe accepte.\n";
    }

    // Email inconnu
    $user = $authService->authenticate('inconnu@test.fr', 'TestPass123!');
    if ($user === null) {
        echo "[OK] Email inconnu refuse.\n";
    } else {
        echo "[ERREUR] Email inconnu accepte.\n";
    }

    echo "\nTests authentification termines.\n";
} finally {
    $pdo->rollBack();
}
