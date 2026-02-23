<?php

namespace App\Exceptions;

use RuntimeException;

class ExternalServiceException extends RuntimeException
{
    protected mixed $response;

    public function __construct(string $message, mixed $response = null, ?\Throwable $previous = null)
    {
        $this->response = $response;
        parent::__construct($message, 0, $previous);
    }

    public function getResponse(): mixed
    {
        return $this->response;
    }
}
