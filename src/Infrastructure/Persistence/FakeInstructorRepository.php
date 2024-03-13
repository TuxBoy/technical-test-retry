<?php

// DO NOT MODIFY THIS FILE

namespace App\Infrastructure\Persistence;

use App\Domain\Model\Instructor;
use App\Domain\Persistence\InstructorRepositoryInterface;

final class FakeInstructorRepository implements InstructorRepositoryInterface
{
    /**
     * @var array<Instructor>
     */
    private array $instructors = [];

    public function add(Instructor $instructor): void
    {
        $this->instructors[$instructor->id()] = $instructor;
    }

    public function get(string $id): ?Instructor
    {
        return $this->instructors[$id] ?? null;
    }

    public function all(): array
    {
        return $this->instructors;
    }
}
