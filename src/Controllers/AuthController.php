<?php

namespace App\Controllers;

use App\Services\AuthService;

class AuthController
{
    private AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        checkCsrf();

        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $GLOBALS['error'] = 'Veuillez remplir tous les champs.';
            return;
        }

        $user = $this->authService->authenticate($email, $password);

        if ($user === null) {
            $GLOBALS['error'] = 'Identifiants incorrects.';
            return;
        }

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id'        => $user['id'],
            'firstname' => $user['firstname'],
            'lastname'  => $user['lastname'],
            'email'     => $user['email'],
            'role'      => $user['role'],
        ];

        header('Location: index.php');
        exit;
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        header('Location: login.php');
        exit;
    }
}
