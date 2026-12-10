<?php

namespace App\Services;

use App\Entities\Ticket;
use App\Entities\Utilisateur;
use App\Exceptions\TicketNotFoundException;
use App\Repositories\TicketRepositoryInterface;

class TicketService
{
    private TicketRepositoryInterface $repository;

    public function __construct(TicketRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function createTicket(
        int $id,
        string $title,
        string $description,
        string $priority,
        Utilisateur $creator
    ): Ticket {
        $ticket = new Ticket($id, $title, $description, $priority, 'ouvert', $creator);
        $this->repository->save($ticket);
        return $ticket;
    }

    public function getTicket(int $id): Ticket
    {
        $ticket = $this->repository->findById($id);
        if ($ticket === null) {
            throw new TicketNotFoundException($id);
        }
        return $ticket;
    }

    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    public function closeTicket(int $id): void
    {
        $ticket = $this->getTicket($id);
        $ticket->close();
        $this->repository->save($ticket);
    }

    public function deleteTicket(int $id): void
    {
        $this->getTicket($id);
        $this->repository->delete($id);
    }
}
