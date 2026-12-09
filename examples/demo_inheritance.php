<?php
require_once __DIR__ . '/../src/Client.php';
require_once __DIR__ . '/../src/Technician.php';

$client = new Client(1, 'Dupont', 'Lucas', 'DupontLucas@entreprise.fr');
$technician = new Technician(2, 'Karidi', 'Yan', 'KaridiYan@entreprise.fr', 'Réseau');

echo $client->getDisplayName() . "\n";
echo $technician->getDisplayName() . "\n";
echo "Specialite : " . $technician->getSpeciality() . "\n";
