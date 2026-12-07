<?php

require_once __DIR__ . '/../src/Ticket.php';

$ticket1 = new Ticket(1, 'Ordinateur ne démarre plus', 'Le PC reste sur un écran noir', 'haute', 'ouvert');
$ticket2 = new Ticket(2, 'Impossible d\'accéder à la messagerie', 'Erreur de mot de passe sur Outlook', 'critique', 'ouvert');

echo $ticket1->title . PHP_EOL;
echo $ticket2->title . PHP_EOL;