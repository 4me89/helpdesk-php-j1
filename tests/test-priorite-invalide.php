<?php

require_once __DIR__ . '/../src/Ticket.php';

$ticket = new Ticket(1, 'Problème imprimante', 'L\'imprimante n\'imprime plus', 'normale', 'ouvert');

// Exception attendue : priorite inconnue
$ticket->changePriority('urgente++');
