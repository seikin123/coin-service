<?php

namespace App\Services\Mock;

use App\Services\PointExchangeServiceInterface;
use App\Services\PointExchangeResult;
use Illuminate\Support\Str;

class MockPointExchangeService implements PointExchangeServiceInterface
{
    public function exchange(int $userId, int $amount, string $destination): PointExchangeResult
    {
        return new PointExchangeResult(
            transactionId: 'mock_' . Str::uuid(),
            status: 'success',
        );
    }
}
