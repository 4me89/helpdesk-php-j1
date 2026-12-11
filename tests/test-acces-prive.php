<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Ticket;

$ticket = new Ticket(1, 'Probleme imprimante', 'L\'imprimante n\'imprime plus', 'normal', 'open', 1);

// PHP refuse l'acces : erreur fatale attendue
$ticket->priority = 'priorite_inconnue';
