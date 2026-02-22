<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Password;

final class Password
{
    private const LENGTH_MIN = 8;

    private const LENGTH_MAX = 255;

    public function __construct(private readonly string $password)
    {
        if (strlen($this->password) < self::LENGTH_MIN && strlen($this->password) < self::LENGTH_MAX) {
            throw new \InvalidArgumentException(sprintf('Password cannot be less than %d bytes', self::LENGTH_MIN));
        }
    }

    public function value(): string
    {
        return $this->password;
    }
}