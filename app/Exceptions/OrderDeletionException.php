<?php

namespace App\Exceptions;

use Exception;

class OrderDeletionException extends Exception
{
    protected $message;

    public function __construct(string $message = "Order cannot be deleted due to business rules.", int $code = 400)
    {
        parent::__construct($message, $code);
    }
}
