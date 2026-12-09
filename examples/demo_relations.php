<?php
require_once __DIR__ . '/../src/Client.php';
require_once __DIR__ . '/../src/Technician.php';
require_once __DIR__ . '/../src/Comment.php';
require_once __DIR__ . '/../src/Ticket.php';

$user = new Client(1, 'Dupont', 'Lucas', 'DupontLucas@entreprise.fr');
$technician = new Technician(2, 'Karidi', 'Yan', 'KaridiYan@entreprise.fr', 'Réseau');

$ticket = new Ticket(1,'Imprimante hors service' , "l'imprimante ne répond plus",'critique','ouvert',$user);
$ticket -> assignTo($technician);
$ticket-> addComment(new Comment(1,
$technician, 'Je regarde le probleme'));
$ticket-> addComment(new Comment(2,
$user, 'Merci'));

$ticket ->display();
echo "Créateur : " . $ticket -> getCreator()->getFirstName() . "\n";

echo "Technicien : " . $ticket-> getAssignedTechnician() -> getFirstName() . "\n";

echo "Commentaires : " . count($ticket->getComments()) . "\n";