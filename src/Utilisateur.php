<?php

class Utilisateur
{
    private int $id;
    private string $lastName;
    private string $firstName;
    private string $email;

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
