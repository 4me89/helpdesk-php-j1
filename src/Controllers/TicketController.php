<?php

namespace App\Controllers;

use App\Entities\Utilisateur;
use App\Exceptions\TicketNotFoundException;
use App\Services\TicketService;

class TicketController
{
    private TicketService $service;

    public function __construct(TicketService $service)
    {
        $this->service = $service;
    }

    public function create(
        int $id,
        string $title,
        string $description,
        string $priority,
        Utilisateur $creator
    ): void {
        $ticket = $this->service->createTicket($id, $title, $description, $priority, $creator);
        echo "Ticket #" . $ticket->getId() . " cree : " . $ticket->getTitle() . "\n";
    }

    public function show(int $id): void
    {
        try {
            $ticket = $this->service->getTicket($id);
            $ticket->display();
        } catch (TicketNotFoundException $e) {
            echo "Erreur : " . $e->getMessage() . "\n";
        }
    }

    public function listAll(): void
    {
        $tickets = $this->service->getAllTickets();
        if (empty($tickets)) {
            echo "Aucun ticket.\n";
            return;
        }
        foreach ($tickets as $ticket) {
            $ticket->display();
            echo "---\n";
        }
    }

    public function close(int $id): void
    {
        try {
            $this->service->closeTicket($id);
            echo "Ticket #$id ferme.\n";
        } catch (TicketNotFoundException $e) {
            echo "Erreur : " . $e->getMessage() . "\n";
        }
    }

    public function delete(int $id): void
    {
        try {
            $this->service->deleteTicket($id);
            echo "Ticket #$id supprime.\n";
        } catch (TicketNotFoundException $e) {
            echo "Erreur : " . $e->getMessage() . "\n";
        }
    }
}
