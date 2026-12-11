<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Ticket;

// Exception attendue : statut inconnu
$ticket = new Ticket(1, 'Probleme imprimante', 'L\'imprimante n\'imprime plus', 'normal', 'termine', 1);
