<?php

namespace App\Exceptions;

use RuntimeException;

class TicketNotFoundException extends RuntimeException
{
    public function __construct(int $id)
    {
        parent::__construct("Ticket #$id introuvable.");
    }
}
