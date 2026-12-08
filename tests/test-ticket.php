<?php

require_once __DIR__ . '/../src/Ticket.php';

// Activite 2 : deux tickets
$ticket1 = new Ticket(1, 'Ordinateur ne démarre plus', 'Le PC reste sur un écran noir', 'haute', 'ouvert');
$ticket2 = new Ticket(2, 'Impossible d\'accéder à la messagerie', 'Erreur de mot de passe sur Outlook', 'critique', 'ouvert');

echo $ticket1->getTitle() . "\n";
echo $ticket2->getTitle() . "\n";

// Modifier un ticket ne change pas l'autre
$ticket1->changeTitle('Ordinateur bloqué au démarrage');
echo $ticket1->getTitle() . "\n";
echo $ticket2->getTitle() . "\n\n";

// Activite 3 : scenario imprimante
$ticket = new Ticket(3, 'Problème imprimante', 'L\'imprimante n\'imprime plus', 'normale', 'ouvert');
$ticket->display();

$ticket->changeTitle('Imprimante hors service');
$ticket->changePriority('haute');
$ticket->close();

echo "\n";
$ticket->display();
echo "\n";

// Activite 4 : controles
echo $ticket->getTitle() . "\n";

$ticket->changeTitle('Imprimante réparée');
echo $ticket->getTitle() . "\n";

try {
    $ticket->changeTitle('');
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}

try {
    $ticket->changePriority('urgente++');
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}

$ticket->changePriority('critique');
echo $ticket->getPriority() . "\n";

try {
    new Ticket(4, 'Test', 'Test', 'urgente++', 'ouvert');
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}

try {
    new Ticket(5, 'Test', 'Test', 'normale', 'termine');
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}

// PHP refuse l'acces a une propriete privee
try {
    $ticket->priority = 'priorite_inconnue';
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}
