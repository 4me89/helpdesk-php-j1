<?php

require_once __DIR__ . '/../config/bootstrap.php';

if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$authController->login();

include __DIR__ . '/../templates/auth/login.php';
