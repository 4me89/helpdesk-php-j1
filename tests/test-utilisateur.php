<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;

$user = new Client(1, 'Martin', 'Lucas', 'lucas.martin@entreprise.fr');
$user->display();
echo "\n";

$user->changeEmail('l.martin@entreprise.fr');
echo $user->getEmail() . "\n";
