<?php

class Ticket
{
    private const ALLOWED_PRIORITIES = ['basse', 'normale', 'haute', 'critique'];
    private const ALLOWED_STATUSES = ['ouvert', 'en_cours', 'ferme'];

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
        string $status
    ) {
        if (!in_array($status, self::ALLOWED_STATUSES, true)) {
            throw new InvalidArgumentException('Etat invalide.');
        }

        $this->id = $id;
        $this->changeTitle($title);
        $this->description = $description;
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

    public function display(): void
    {
        echo 'Ticket #' . $this->id . PHP_EOL;
        echo 'Titre : ' . $this->title . PHP_EOL;
        echo 'Description : ' . $this->description . PHP_EOL;
        echo 'Priorite : ' . $this->priority . PHP_EOL;
        echo 'Etat : ' . $this->status . PHP_EOL;
    }

    public function changeTitle(string $newTitle): void
    {
        if (trim($newTitle) === '') {
            throw new InvalidArgumentException('Le titre ne peut pas etre vide.');
        }

        $this->title = $newTitle;
    }

    public function changePriority(string $newPriority): void
    {
        if (!in_array($newPriority, self::ALLOWED_PRIORITIES, true)) {
            throw new InvalidArgumentException('Priorite invalide.');
        }

        $this->priority = $newPriority;
    }

    public function close(): void
    {
        $this->status = 'ferme';
    }
}
