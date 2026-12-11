<?php

namespace App\Exceptions;

use RuntimeException;

class AccessDeniedException extends RuntimeException
{
    public function __construct(string $message = 'Acces refuse.')
    {
        parent::__construct($message);
    }
}
