<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/database.php';

use App\Database\Database;
use App\Entities\Ticket;
use App\Repositories\TicketRepository;

$pdo = Database::getConnection();
$repo = new TicketRepository();

$pdo->beginTransaction();

try {
    echo "=== Test CRUD tickets ===\n";

    $pdo->exec("INSERT INTO users (firstname, lastname, email, password, role)
                VALUES ('Test', 'User', 'test-crud@test.fr', 'hash', 'user')");
    $userId = (int) $pdo->lastInsertId();

    // Create
    $ticket = new Ticket(null, 'Probleme imprimante', 'L\'imprimante ne repond plus du tout', 'high', 'open', $userId);
    $id = $repo->create($ticket);
    echo "[OK] Ticket cree avec l'id $id\n";

    // Read
    $found = $repo->findById($id);
    if ($found !== null && $found['title'] === 'Probleme imprimante') {
        echo "[OK] Ticket retrouve par id.\n";
    } else {
        echo "[ERREUR] Ticket non retrouve.\n";
    }

    // Update
    $ticket->setId($id);
    $ticket->setStatus('in_progress');
    $repo->update($ticket);
    $updated = $repo->findById($id);
    if ($updated['status'] === 'in_progress') {
        echo "[OK] Statut modifie.\n";
    } else {
        echo "[ERREUR] Statut non modifie.\n";
    }

    // Delete
    $deleted = $repo->delete($id);
    $gone = $repo->findById($id);
    if ($deleted && $gone === null) {
        echo "[OK] Ticket supprime.\n";
    } else {
        echo "[ERREUR] Suppression echouee.\n";
    }

    echo "\nTests CRUD termines.\n";
} finally {
    $pdo->rollBack();
}
