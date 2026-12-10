<?php

namespace App\Entities;

use App\Contract\NotifiableInterface;
use InvalidArgumentException;

class Ticket implements NotifiableInterface
{
    private Utilisateur $creator;
    private ?Utilisateur $technician = null;
    private array $comments = [];
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        Utilisateur $creator
    ) {
        $allowedStatuses = [
            'ouvert',
            'en_cours',
            'ferme'
        ];

        if (!in_array($status, $allowedStatuses, true)) {
            throw new InvalidArgumentException('Etat invalide.');
        }

        $this->id = $id;
        $this->description = $description;
        $this->changeTitle($title);
        $this->creator = $creator;
        $this->changePriority($priority);
        $this->status = $status;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getPriority(): string
    {
        return $this->priority;
    }

        public function getStatus(): string
    {
        return $this->status;
    }

    public function getCreator(): Utilisateur
    {
        return $this->creator;
    }
    public function
    assignTo(Utilisateur$technician):void
    {
        $this->technician = $technician;
    }
    public function
    getAssignedTechnician(): ?Utilisateur
    {
        return $this->technician;
    }

    public function
    unassign(): void
    {
        $this->technician = null;
    }
    public function addComment(Comment $comment):void
    {
        $this->comments[] = $comment;
    }

    public function getComments(): array
    {
        return $this -> comments;
    }
    public function display(): void
    {
        echo "Ticket " . $this->id . "\n";
        echo "Titre : " . $this->title . "\n";
        echo "Description : " . $this->description . "\n";
        echo "Priorite : " . $this->priority . "\n";
        echo "Etat : " . $this->status . "\n";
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
        $allowedPriorities = [
            'basse',
            'normale',
            'haute',
            'critique'
        ];

        if (!in_array($priority, $allowedPriorities, true)) {
            throw new InvalidArgumentException('Priorite invalide.');
        }

        $this->priority = $priority;
    }

    public function close(): void
    {
        $this->status = 'ferme';
    }

    public function getNotificationMessage(): string
    {
        return 'Le ticket #' . $this->id . ' "' . $this->title . '" est actuellement ' . $this->status . '.';
    }
}
