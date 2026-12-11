<?php

require_once __DIR__ . '/../config/bootstrap.php';

requireLogin();

$id = (int) ($_GET['id'] ?? 0);
$ticketController->changeStatus($id);
