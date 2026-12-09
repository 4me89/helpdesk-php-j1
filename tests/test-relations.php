<?php

require_once __DIR__ . '/../src/Client.php';
require_once __DIR__ . '/../src/Technician.php';
require_once __DIR__ . '/../src/Comment.php';
require_once __DIR__ . '/../src/Ticket.php';

$user = new Client(1, 'Dupont', 'Lucas', 'DupontLucas@entreprise.fr');
$tech = new Technician(2, 'Karidi', 'Yan', 'KaridiYan@entreprise.fr', 'Réseau');
$ticket = new Ticket(1, 'Imprimante hors service', 'Ne répond plus', 'critique', 'ouvert', $user);

// Le créateur est bien enregistré
if ($ticket->getCreator() !== $user) throw new Exception('Créateur incorrect');

// Pas de technicien au départ
if ($ticket->getAssignedTechnician() !== null) throw new Exception('Technicien déjà assigné');

// Assigner puis désassigner
$ticket->assignTo($tech);
if ($ticket->getAssignedTechnician() !== $tech) throw new Exception('Assignation ratée');
$ticket->unassign();
if ($ticket->getAssignedTechnician() !== null) throw new Exception('Désassignation ratée');

// Commentaires
$ticket->addComment(new Comment(1, $tech, 'Imprimante réparée'));
if (count($ticket->getComments()) !== 1) throw new Exception('Commentaire non ajouté');

echo "Tous les tests des relations sont OK\n";
