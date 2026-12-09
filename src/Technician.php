<?php

require_once __DIR__ . '/Utilisateur.php';

class Technician extends Utilisateur
{
    private string $speciality;

    public function __construct(int $id, string $lastName, string $firstName, string $email, string $speciality)
    {
        parent::__construct($id, $lastName, $firstName, $email);
        $this->speciality = $speciality;
    }

    public function getSpeciality(): string
    {
        return $this->speciality;
    }

    public function getRole(): string
    {
        return 'Technicien';
    }
}
