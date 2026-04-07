<?php

namespace App\Infrastructure;

use App\Application\RateLimiterInterface;
use App\Domain\Exception\TooManyRequestsException;

class InMemoryRateLimiter implements RateLimiterInterface
{
    private array $calls = [];

    private array $limits = [
        'login_api' => 5,
        'register_api' => 3,
    ];

    /**
     * @throws TooManyRequestsException
     */
    public function consume(string $key, string $limiterName, int $tokens = 1): void
    {
        if (!isset($this->limits[$limiterName])) {
            throw new \InvalidArgumentException("Unknown limiter '$limiterName'");
        }

        $limit = $this->limits[$limiterName];

        if (!isset($this->calls[$limiterName])) {
            $this->calls[$limiterName] = [];
        }

        if (!isset($this->calls[$limiterName][$key])) {
            $this->calls[$limiterName][$key] = 0;
        }

        $this->calls[$limiterName][$key] += $tokens;

        if ($this->calls[$limiterName][$key] > $limit) {
            throw new TooManyRequestsException();
        }
    }

    public function reset(string $key, string $limiterName): void
    {
        $this->calls[$limiterName][$key] = 0;
    }
}