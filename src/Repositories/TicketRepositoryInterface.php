<?php

namespace App\Repositories;

use App\Entities\Ticket;

interface TicketRepositoryInterface
{
    public function save(Ticket $ticket): void;

    public function findById(int $id): ?Ticket;

    public function findAll(): array;

    public function delete(int $id): void;
}
