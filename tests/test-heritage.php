<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\Technician;
use App\Entities\Utilisateur;

$erreur = false;
try {
    $user = new Utilisateur(1, 'Dupont', 'Lucas', 'DupontLucas@entreprise.fr');
} catch (Error $e) {
    $erreur = true;
}
if (!$erreur) throw new Exception('Utilisateur ne devrait pas etre instanciable');

$client = new Client(1, 'Dupont', 'Lucas', 'DupontLucas@entreprise.fr');
$tech = new Technician(2, 'Karidi', 'Yan', 'KaridiYan@entreprise.fr', 'Reseau');

if ($client->getName() !== 'Lucas Dupont') throw new Exception('Nom du client faux');
if ($client->getEmail() !== 'DupontLucas@entreprise.fr') throw new Exception('Email du client faux');
if ($tech->getName() !== 'Yan Karidi') throw new Exception('Nom du technicien faux');
if ($tech->getEmail() !== 'KaridiYan@entreprise.fr') throw new Exception('Email du technicien faux');

if ($client->getRole() !== 'Client') throw new Exception('Role du client faux');
if ($tech->getRole() !== 'Technicien') throw new Exception('Role du technicien faux');

if ($tech->getSpeciality() !== 'Reseau') throw new Exception('Specialite fausse');

if (!($client instanceof Utilisateur)) throw new Exception('Client n\'est pas un Utilisateur');
if (!($tech instanceof Utilisateur)) throw new Exception('Technician n\'est pas un Utilisateur');

echo "Tous les tests d'heritage sont OK\n";
