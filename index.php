<?php

require_once __DIR__ . '/src/Ticket.php';

$ticket1 = new Ticket(1, 'Ordinateur ne démarre plus', 'Le PC reste sur un écran noir', 'haute', 'ouvert');
$ticket2 = new Ticket(2, 'Problème de connexion Wi-Fi', 'Le Wi-Fi se coupe souvent', 'normale', 'ouvert');
$ticket3 = new Ticket(3, 'Accès à la messagerie impossible', 'Erreur de mot de passe sur Outlook', 'critique', 'ouvert');

$ticket1->display();
echo "\n";
$ticket2->display();
echo "\n";
$ticket3->display();
echo "\n";

$ticket1->changePriority('critique');
$ticket2->changeTitle('Wi-Fi instable');
$ticket3->close();

try {
    $ticket2->changePriority('urgente++');
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n\n";
}

$ticket1->display();
echo "\n";
$ticket2->display();
echo "\n";
$ticket3->display();
