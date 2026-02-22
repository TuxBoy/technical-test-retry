<?php

declare(strict_types=1);

namespace App\Domain\Model;

use App\Domain\ValueObject\Email\Email;
use App\Domain\ValueObject\Password\Password;

final class User implements \JsonSerializable
{
    public function __construct(
        private string $id,
        private string $name,
        private Email $email,
        private string $username,
        private Password $password,
        private string $companyName,
    ){}

    public static function create(
        string $id,
        string $name,
        string $email,
        string $username,
        string $password,
        string $companyName
    ): self {
        return new self(
            id: $id,
            name: $name,
            email: new Email($email),
            username: $username,
            password: new Password($password),
            companyName: $companyName
        );
    }

    public function id(): string
    {
        return $this->id;
    }

    /**
     * @return array<string>
     */
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => (string)$this->email,
            'username' => $this->username,
            'companyName' => $this->companyName,
        ];
    }
}