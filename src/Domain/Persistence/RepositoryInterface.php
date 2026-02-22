<?php

declare(strict_types=1);

namespace App\Domain\Persistence;

/**
 * @template T of object
 */
interface RepositoryInterface
{
    /**
     * @return array<T>
     */
    public function all(): array;
}