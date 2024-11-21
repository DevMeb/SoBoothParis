<?php

namespace App\Exceptions;

use Exception;

class ExpiredTokenException extends Exception
{
    public function __construct()
    {
        parent::__construct('Le token a expiré.');
    }
}
