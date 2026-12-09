<?php

require_once __DIR__ . '/../src/Client.php';
require_once __DIR__ . '/../src/Technician.php';
require_once __DIR__ . '/../src/Comment.php';
require_once __DIR__ . '/../src/Ticket.php';

$client = new Client(1, 'Dupont', 'Lucas', 'DupontLucas@entreprise.fr');
$tech = new Technician(2, 'Karidi', 'Yan', 'KaridiYan@entreprise.fr', 'Réseau');

$ticket = new Ticket(1, 'Imprimante hors service', "l'imprimante ne répond plus", 'critique', 'ouvert', $client);
$comment = new Comment(1, $tech, 'Je regarde le probleme');

if (!($ticket instanceof NotifiableInterface)) throw new Exception('Ticket doit implementer NotifiableInterface');
if (!($comment instanceof NotifiableInterface)) throw new Exception('Comment doit implementer NotifiableInterface');

if ($ticket->getNotificationMessage() !== 'Le ticket #1 "Imprimante hors service" est actuellement ouvert.') throw new Exception('Message du ticket faux');
if ($comment->getNotificationMessage() !== 'Nouveau commentaire de Yan Karidi : Je regarde le probleme') throw new Exception('Message du commentaire faux');

echo "Tous les tests de notification sont OK\n";
