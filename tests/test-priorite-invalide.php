<?php

require_once __DIR__ . '/../src/Client.php';
require_once __DIR__ . '/../src/Ticket.php';

$user = new Client(1, 'Dupont', 'Lucas', 'DupontLucas@entreprise.fr');

$ticket = new Ticket(1, 'Problème imprimante', 'L\'imprimante n\'imprime plus', 'normale', 'ouvert', $user);

// Exception attendue : priorite inconnue
$ticket->changePriority('urgente++');
