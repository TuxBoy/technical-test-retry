<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Model\User;
use App\Domain\Persistence\RepositoryInterface;
use App\Domain\Persistence\UserRepositoryInterface;

/**
 * @implements RepositoryInterface<User>
 */
final class FakeUsersRepository implements UserRepositoryInterface
{

    /**
     * @var array<User>
     */
    private array $users = [];

    public function add(User $user): void
    {
        $this->users[$user->id()] = $user;
    }

    public function all(): array
    {
        return $this->users;
    }
}