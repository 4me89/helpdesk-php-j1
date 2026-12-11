<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;

$user = new Client(1, 'Martin', 'Lucas', 'lucas.martin@entreprise.fr');

// Exception attendue : e-mail invalide
$user->changeEmail('pas-un-email');
