<?php

namespace App\Services;

interface PointExchangeServiceInterface
{
    public function exchange(int $userId, int $amount, string $destination): PointExchangeResult;
}
