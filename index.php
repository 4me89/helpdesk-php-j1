<?php

require_once __DIR__ . '/src/Ticket.php';

$ticket1 = new Ticket(1, 'Ordinateur ne démarre plus', 'Le PC reste sur un écran noir', 'haute', 'ouvert');
$ticket2 = new Ticket(2, 'Problème de connexion Wi-Fi', 'Le Wi-Fi se coupe toutes les 5 minutes', 'normale', 'ouvert');
$ticket3 = new Ticket(3, 'Accès à la messagerie impossible', 'Erreur de mot de passe sur Outlook', 'critique', 'ouvert');

echo '=== Etat initial ===' . PHP_EOL;
$ticket1->display();
echo PHP_EOL;
$ticket2->display();
echo PHP_EOL;
$ticket3->display();

$ticket1->changePriority('critique');
$ticket2->changeTitle('Wi-Fi instable au 3e étage');
$ticket3->close();

try {
    $ticket2->changePriority('urgente++');
} catch (InvalidArgumentException $e) {
    echo PHP_EOL . 'Valeur refusee : ' . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . '=== Etat final ===' . PHP_EOL;
$ticket1->display();
echo PHP_EOL;
$ticket2->display();
echo PHP_EOL;
$ticket3->display();
