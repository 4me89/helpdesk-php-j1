<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/database.php';

use App\Database\Database;
use App\Entities\Ticket;
use App\Repositories\TicketRepository;
use App\Services\TicketService;

$pdo = Database::getConnection();
$repo = new TicketRepository();
$service = new TicketService($repo);

$pdo->beginTransaction();

try {
    echo "=== Test du service ===\n";

    $pdo->exec("INSERT INTO users (firstname, lastname, email, password, role)
                VALUES ('Test', 'Service', 'test-svc@test.fr', 'hash', 'user')");
    $userId = (int) $pdo->lastInsertId();

    // Description trop courte
    try {
        $ticket = new Ticket(null, 'Titre valide', 'court', 'normal', 'open', $userId);
        $service->createTicket($ticket);
        echo "[ERREUR] Description courte acceptee.\n";
    } catch (InvalidArgumentException $e) {
        echo "[OK] Description courte refusee.\n";
    }

    // Creation valide
    $ticket = new Ticket(null, 'Ecran bleu', 'Mon ordinateur affiche un ecran bleu au demarrage', 'high', 'open', $userId);
    $id = $service->createTicket($ticket);
    echo "[OK] Ticket cree via le service, id = $id\n";

    // Droits d'acces
    $user = ['id' => $userId, 'role' => 'user'];
    $admin = ['id' => 999, 'role' => 'admin'];

    try {
        $service->deleteTicket($id, $user);
        echo "[ERREUR] User a pu supprimer.\n";
    } catch (\App\Exceptions\AccessDeniedException $e) {
        echo "[OK] Suppression refusee pour user.\n";
    }

    $service->deleteTicket($id, $admin);
    echo "[OK] Admin a pu supprimer.\n";

    echo "\nTests service termines.\n";
} finally {
    $pdo->rollBack();
}
