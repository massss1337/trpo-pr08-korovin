<?php

namespace App\Core;

final class Csrf
{
    public function __construct(public readonly string $token)
    {
    }

    public function matches(mixed $value): bool
    {
        return is_string($value) && hash_equals($this->token, $value);
    }
}
