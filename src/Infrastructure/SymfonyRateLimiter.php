<?php

namespace App\Infrastructure;

use App\Application\RateLimiterInterface;
use App\Domain\Exception\TooManyRequestsException;
use Symfony\Component\RateLimiter\RateLimiterFactory;

readonly class SymfonyRateLimiter implements RateLimiterInterface
{
    public function __construct(
        private RateLimiterFactory $loginApiLimiter,
        private RateLimiterFactory $orderSubmitLimiter,
    ) {}

    /**
     * @throws TooManyRequestsException
     */
    public function consume(string $key, string $limiterName): void
    {
        $factory = match ($limiterName) {
            'login_api' => $this->loginApiLimiter,
            'register_api' => $this->orderSubmitLimiter,
            default => throw new \InvalidArgumentException('Unknown limiter')
        };


        $limit = $factory->create($key)->consume();

        if (!$limit->isAccepted()) {
            throw new TooManyRequestsException();
        }
    }
}