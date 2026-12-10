<?php

namespace App\Entities;

use InvalidArgumentException;

abstract class Utilisateur
{
    protected int $id;
    protected string $lastName;
    protected string $firstName;
    protected string $email;

    public function __construct(int $id, string $lastName, string $firstName, string $email)
    {
        $this->id = $id;
        $this->lastName = $lastName;
        $this->firstName = $firstName;
        $this->changeEmail($email);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getName(): string
    {
        return $this->firstName . ' ' . $this->lastName;
    }

    public function getDisplayName(): string
    {
        return $this->getName() . ' (' . $this->getRole() . ')';
    }

    abstract public function getRole(): string;


    public function display(): void
    {
        echo "Utilisateur " . $this->id . "\n";
        echo "Nom : " . $this->lastName . "\n";
        echo "Prenom : " . $this->firstName . "\n";
        echo "E-mail : " . $this->email . "\n";
    }

    public function changeEmail(string $newEmail): void
    {
        if (filter_var($newEmail, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('E-mail invalide.');
        }

        $this->email = $newEmail;
    }
}
