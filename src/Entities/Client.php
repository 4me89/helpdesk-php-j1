<?php

namespace App\Entities;

class Client extends Utilisateur
{
    public function getRole(): string
    {
        return 'Client';
    }
}
