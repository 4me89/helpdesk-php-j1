<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Ticket;

$ticket = new Ticket(1, 'Probleme imprimante', 'L\'imprimante n\'imprime plus', 'normal', 'open', 1);

// Exception attendue : priorite inconnue
$ticket->changePriority('urgente++');
