<?php

require_once __DIR__ . '/src/Ticket.php';
require_once __DIR__. '/src/Utilisateur.php';

$user = new Utilisateur(1,'Martin', 'Lucas','lucas.martin@entreprise.fr');

$ticket1 = new Ticket(1, 'Ordinateur ne démarre plus', 'Le PC reste sur un écran noir', 'haute', 'ouvert',$user);
$ticket2 = new Ticket(2, 'Problème de connexion Wi-Fi', 'Le Wi-Fi se coupe souvent', 'normale', 'ouvert',$user);
$ticket3 = new Ticket(3, 'Accès à la messagerie impossible', 'Erreur de mot de passe sur Outlook', 'critique', 'ouvert', $user);

$ticket1->display();
echo "\n";
$ticket2->display();
echo "\n";
$ticket3->display();
echo "\n";

$ticket1->changePriority('critique');
$ticket2->changeTitle('Wi-Fi instable');
$ticket3->close();

$ticket1->display();
echo "\n";
$ticket2->display();
echo "\n";
$ticket3->display();
