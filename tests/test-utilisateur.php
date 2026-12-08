<?php

require_once __DIR__ . '/../src/Utilisateur.php';

$user = new Utilisateur(1, 'Martin', 'Lucas', 'lucas.martin@entreprise.fr');
$user->display();
echo "\n";

$user->changeEmail('l.martin@entreprise.fr');
echo $user->getEmail() . "\n";
