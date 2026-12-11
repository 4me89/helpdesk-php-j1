<?php

session_start();

ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/database.php';

use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Services\TicketService;
use App\Services\AuthService;
use App\Controllers\TicketController;
use App\Controllers\AuthController;

$ticketRepo = new TicketRepository();
$userRepo = new UserRepository();
$ticketService = new TicketService($ticketRepo);
$authService = new AuthService($userRepo);
$ticketController = new TicketController($ticketService);
$authController = new AuthController($authService);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function requireLogin(): void
{
    if (!isset($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
}

function checkCsrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        exit('Requete non autorisee.');
    }
}
