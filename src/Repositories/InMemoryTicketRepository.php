<?php

namespace App\Repositories;

use App\Entities\Ticket;

class InMemoryTicketRepository implements TicketRepositoryInterface
{
    private array $tickets = [];

    public function save(Ticket $ticket): void
    {
        $this->tickets[$ticket->getId()] = $ticket;
    }

    public function findById(int $id): ?Ticket
    {
        return $this->tickets[$id] ?? null;
    }

    public function findAll(): array
    {
        return array_values($this->tickets);
    }

    public function delete(int $id): void
    {
        unset($this->tickets[$id]);
    }
}
