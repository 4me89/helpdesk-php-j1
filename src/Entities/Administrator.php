<?php

namespace App\Entities;

class Administrator extends Utilisateur
{
    public function getRole(): string
    {
        return 'Administrateur';
    }
}
