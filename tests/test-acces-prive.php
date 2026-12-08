<?php

require_once __DIR__ . '/../src/Ticket.php';

$ticket = new Ticket(1, 'Problème imprimante', 'L\'imprimante n\'imprime plus', 'normale', 'ouvert');

// PHP refuse l'acces : erreur fatale attendue
$ticket->priority = 'priorite_inconnue';
