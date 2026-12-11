<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Ticket;

$ticket1 = new Ticket(1, 'Ordinateur ne demarre plus', 'Le PC reste sur un ecran noir', 'high', 'open', 1);
$ticket2 = new Ticket(2, 'Impossible d\'acceder a la messagerie', 'Erreur de mot de passe sur Outlook', 'urgent', 'open', 1);

echo $ticket1->getTitle() . "\n";
echo $ticket2->getTitle() . "\n";

$ticket1->changeTitle('Ordinateur bloque au demarrage');
echo $ticket1->getTitle() . "\n";
echo $ticket2->getTitle() . "\n\n";

$ticket = new Ticket(3, 'Probleme imprimante', 'L\'imprimante n\'imprime plus', 'normal', 'open', 1);
echo "Ticket " . $ticket->getId() . "\n";
echo "Titre : " . $ticket->getTitle() . "\n";
echo "Priorite : " . $ticket->getPriority() . "\n";
echo "Statut : " . $ticket->getStatus() . "\n";

$ticket->changeTitle('Imprimante hors service');
$ticket->changePriority('high');
$ticket->close();

echo "\nTitre : " . $ticket->getTitle() . "\n";
echo "Priorite : " . $ticket->getPriority() . "\n";
echo "Statut : " . $ticket->getStatus() . "\n";
