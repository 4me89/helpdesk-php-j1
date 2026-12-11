<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/database.php';

use App\Database\Database;

$pdo = Database::getConnection();

$users = [
    ['Lucas', 'Martin', 'lucas.martin@entreprise.fr', 'Password123!', 'user'],
    ['Sophie', 'Durand', 'sophie.durand@entreprise.fr', 'Password123!', 'user'],
    ['Pierre', 'Lefevre', 'pierre.lefevre@entreprise.fr', 'Password123!', 'technician'],
    ['Admin', 'Helpdesk', 'admin@entreprise.fr', 'Admin123!', 'admin'],
];

$sql = "INSERT INTO users (firstname, lastname, email, password, role)
        VALUES (:firstname, :lastname, :email, :password, :role)";

$stmt = $pdo->prepare($sql);

foreach ($users as $u) {
    $stmt->execute([
        'firstname' => $u[0],
        'lastname'  => $u[1],
        'email'     => $u[2],
        'password'  => password_hash($u[3], PASSWORD_DEFAULT),
        'role'      => $u[4],
    ]);
    echo "Utilisateur {$u[2]} cree.\n";
}

echo "\nSeed termine.\n";
