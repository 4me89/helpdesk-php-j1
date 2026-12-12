<?php

namespace App\Controllers;

use App\Entities\Ticket;
use App\Exceptions\AccessDeniedException;
use App\Services\TicketService;
use InvalidArgumentException;

class TicketController
{
    private TicketService $service;

    public function __construct(TicketService $service)
    {
        $this->service = $service;
    }

    public function index(): void
    {
        $user = $_SESSION['user'];

        if ($user['role'] === 'user') {
            $tickets = $this->service->getTicketsByUser((int) $user['id']);
        } else {
            $tickets = $this->service->getAllTickets();
        }

        include __DIR__ . '/../../templates/tickets/list.php';
    }

    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            checkCsrf();

            try {
                $ticket = new Ticket(
                    null,
                    $_POST['title'] ?? '',
                    $_POST['description'] ?? '',
                    $_POST['priority'] ?? 'normal',
                    'open',
                    (int) $_SESSION['user']['id']
                );

                $this->service->createTicket($ticket);
                header('Location: index.php?created=1');
                exit;
            } catch (InvalidArgumentException $e) {
                $error = $e->getMessage();
            }
        }

        include __DIR__ . '/../../templates/tickets/create.php';
    }

    public function show(int $id): void
    {
        $ticket = $this->service->getTicket($id);

        if ($ticket === null) {
            http_response_code(404);
            $error = 'Ticket introuvable.';
            include __DIR__ . '/../../templates/error.php';
            return;
        }

        if (!$this->service->canAccess($ticket, $_SESSION['user'])) {
            http_response_code(403);
            $error = 'Acces refuse.';
            include __DIR__ . '/../../templates/error.php';
            return;
        }

        $labels = include __DIR__ . '/../../config/tickets.php';
        include __DIR__ . '/../../templates/tickets/show.php';
    }

    public function changeStatus(int $id): void
    {
        checkCsrf();

        try {
            $this->service->changeStatus(
                $id,
                $_POST['status'] ?? '',
                $_SESSION['user']
            );
            $_SESSION['flash'] = 'Statut modifie.';
        } catch (InvalidArgumentException|AccessDeniedException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        }

        header("Location: ticket.php?id=$id");
        exit;
    }

    public function delete(int $id): void
    {
        checkCsrf();

        try {
            $this->service->deleteTicket($id, $_SESSION['user']);
            $_SESSION['flash'] = 'Ticket supprime.';
        } catch (InvalidArgumentException|AccessDeniedException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        }

        header('Location: index.php');
        exit;
    }
}
