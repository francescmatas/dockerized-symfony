<?php

namespace App\Application;

interface RateLimiterInterface
{
    public function consume(string $key, string $limiterName): void;
}