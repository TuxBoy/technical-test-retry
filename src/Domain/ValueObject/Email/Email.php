<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Email;

final readonly class Email implements \Stringable
{
    public function __construct(private string $email)
    {
        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException(sprintf('"%s" is not a valid email address', $this->email));
        }
    }

    public function value(): string
    {
        return $this->email;
    }

    public function __toString(): string
    {
        return $this->value();
    }
}