<?php

require_once __DIR__ . '/../src/Client.php';

$user = new Client(1, 'Martin', 'Lucas', 'lucas.martin@entreprise.fr');

// Exception attendue : e-mail invalide
$user->changeEmail('pas-un-email');
