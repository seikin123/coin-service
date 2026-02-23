<?php

namespace App\Services;

readonly class PointExchangeResult
{
    public function __construct(
        public string $transactionId,
        public string $status,
    ) {}
}
