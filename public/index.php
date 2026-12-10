<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\TicketController;
use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);
$controller = new TicketController($service);

$client = new Client(1, 'Martin', 'Lucas', 'lucas.martin@entreprise.fr');

echo "=== Creation des tickets ===\n";
$controller->create(1, 'Ordinateur ne demarre plus', 'Le PC reste sur un ecran noir', 'haute', $client);
$controller->create(2, 'Probleme de connexion Wi-Fi', 'Le Wi-Fi se coupe souvent', 'normale', $client);
$controller->create(3, 'Acces messagerie impossible', 'Erreur de mot de passe sur Outlook', 'critique', $client);

echo "\n=== Liste des tickets ===\n";
$controller->listAll();

echo "\n=== Fermeture du ticket #1 ===\n";
$controller->close(1);

echo "\n=== Affichage du ticket #1 ===\n";
$controller->show(1);

echo "\n=== Suppression du ticket #2 ===\n";
$controller->delete(2);

echo "\n=== Liste apres suppression ===\n";
$controller->listAll();

echo "\n=== Ticket introuvable ===\n";
$controller->show(99);
