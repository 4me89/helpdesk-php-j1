<?php

namespace App\Entities;

use InvalidArgumentException;

class Ticket
{
    private ?int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;
    private int $userId;

    public function __construct(
        ?int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        int $userId
    ) {
        if (trim($title) === '') {
            throw new InvalidArgumentException('Titre vide.');
        }

        if (!in_array($status, ['open', 'in_progress', 'waiting', 'closed'], true)) {
            throw new InvalidArgumentException('Statut invalide.');
        }

        if (!in_array($priority, ['low', 'normal', 'high', 'urgent'], true)) {
            throw new InvalidArgumentException('Priorite invalide.');
        }

        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->priority = $priority;
        $this->status = $status;
        $this->userId = $userId;
    }

    public function getId(): ?int { return $this->id; }

    public function setId(int $id): void { $this->id = $id; }

    public function getTitle(): string { return $this->title; }

    public function getDescription(): string { return $this->description; }

    public function getPriority(): string { return $this->priority; }

    public function getStatus(): string { return $this->status; }

    public function getUserId(): int { return $this->userId; }

    public function setStatus(string $status): void
    {
        if (!in_array($status, ['open', 'in_progress', 'waiting', 'closed'], true)) {
            throw new InvalidArgumentException('Statut invalide.');
        }
        $this->status = $status;
    }

    public function changeTitle(string $newTitle): void
    {
        if (trim($newTitle) === '') {
            throw new InvalidArgumentException('Titre vide.');
        }
        $this->title = $newTitle;
    }

    public function changePriority(string $priority): void
    {
        if (!in_array($priority, ['low', 'normal', 'high', 'urgent'], true)) {
            throw new InvalidArgumentException('Priorite invalide.');
        }
        $this->priority = $priority;
    }

    public function close(): void
    {
        $this->status = 'closed';
    }
}
