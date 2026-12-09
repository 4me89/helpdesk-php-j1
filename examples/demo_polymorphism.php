<?php
require_once __DIR__ . '/../src/Client.php';
require_once __DIR__ . '/../src/Technician.php';
require_once __DIR__ . '/../src/Comment.php';
require_once __DIR__ . '/../src/Ticket.php';

function displayNotification(NotifiableInterface $item): void
{
    echo $item->getNotificationMessage() . "\n";
}

$client = new Client(1, 'Dupont', 'Lucas', 'DupontLucas@entreprise.fr');
$technician = new Technician(2, 'Karidi', 'Yan', 'KaridiYan@entreprise.fr', 'Réseau');

$ticket = new Ticket(1, 'Imprimante hors service', "l'imprimante ne répond plus", 'critique', 'ouvert', $client);
$comment = new Comment(1, $technician, 'Je regarde le probleme');

$items = [$ticket, $comment];

foreach ($items as $item) {
    displayNotification($item);
}
