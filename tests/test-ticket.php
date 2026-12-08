<?php

require_once __DIR__ . '/../src/Ticket.php';

$ticket1 = new Ticket(1, 'Ordinateur ne démarre plus', 'Le PC reste sur un écran noir', 'haute', 'ouvert');
$ticket2 = new Ticket(2, 'Impossible d\'accéder à la messagerie', 'Erreur de mot de passe sur Outlook', 'critique', 'ouvert');

echo $ticket1->title . PHP_EOL;
echo $ticket2->title . PHP_EOL;

echo PHP_EOL . '--- Scenario imprimante ---' . PHP_EOL;

$ticket = new Ticket(3, 'Problème imprimante', 'L\'imprimante du 2e étage n\'imprime plus', 'normale', 'ouvert');
$ticket->display();

$ticket->changeTitle('Imprimante hors service');
$ticket->changePriority('haute');
$ticket->close();

echo PHP_EOL . 'Apres modifications :' . PHP_EOL;
$ticket->display();
