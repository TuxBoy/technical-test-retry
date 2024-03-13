<?php

namespace App\Domain\Persistence;

interface RepositoryInterface
{
    public function all(): array;
}