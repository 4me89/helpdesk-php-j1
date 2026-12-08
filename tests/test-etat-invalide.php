<?php

require_once __DIR__ . '/../src/Ticket.php';

// Exception attendue : etat inconnu
$ticket = new Ticket(1, 'Problème imprimante', 'L\'imprimante n\'imprime plus', 'normale', 'termine');
