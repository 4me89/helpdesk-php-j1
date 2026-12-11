<?php

namespace App\Services;

use App\Entities\Ticket;
use App\Exceptions\AccessDeniedException;
use App\Repositories\TicketRepository;
use InvalidArgumentException;

class TicketService
{
    private TicketRepository $repository;

    public function __construct(TicketRepository $repository)
    {
        $this->repository = $repository;
    }

    public function createTicket(Ticket $ticket): int
    {
        if (trim($ticket->getTitle()) === '') {
            throw new InvalidArgumentException('Le titre est obligatoire.');
        }

        if (strlen(trim($ticket->getDescription())) < 10) {
            throw new InvalidArgumentException(
                'La description doit contenir au moins 10 caracteres.'
            );
        }

        $allowed = ['low', 'normal', 'high', 'urgent'];
        if (!in_array($ticket->getPriority(), $allowed, true)) {
            throw new InvalidArgumentException('Priorite invalide.');
        }

        return $this->repository->create($ticket);
    }

    public function getTicket(int $id): ?array
    {
        return $this->repository->findById($id);
    }

    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    public function getTicketsByUser(int $userId): array
    {
        return $this->repository->findByUserId($userId);
    }

    public function changeStatus(int $ticketId, string $newStatus, array $user): void
    {
        $ticket = $this->repository->findById($ticketId);
        if ($ticket === null) {
            throw new InvalidArgumentException('Ticket introuvable.');
        }

        if ($user['role'] === 'user' && (int) $ticket['user_id'] !== (int) $user['id']) {
            throw new AccessDeniedException();
        }

        $allowed = ['open', 'in_progress', 'waiting', 'closed'];
        if (!in_array($newStatus, $allowed, true)) {
            throw new InvalidArgumentException('Statut invalide.');
        }

        $entity = new Ticket(
            (int) $ticket['id'],
            $ticket['title'],
            $ticket['description'],
            $ticket['priority'],
            $newStatus,
            (int) $ticket['user_id']
        );
        $this->repository->update($entity);
    }

    public function deleteTicket(int $ticketId, array $user): void
    {
        $ticket = $this->repository->findById($ticketId);
        if ($ticket === null) {
            throw new InvalidArgumentException('Ticket introuvable.');
        }

        if ($user['role'] !== 'admin') {
            throw new AccessDeniedException(
                'Seul un administrateur peut supprimer.'
            );
        }

        $this->repository->delete($ticketId);
    }

    public function canAccess(array $ticket, array $user): bool
    {
        if ($user['role'] === 'technician' || $user['role'] === 'admin') {
            return true;
        }
        return (int) $ticket['user_id'] === (int) $user['id'];
    }
}
