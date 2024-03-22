<?php

// DO NOT MODIFY THIS FILE

namespace App\Infrastructure\Persistence;

use App\Domain\Model\Instructor;
use App\Domain\Persistence\InstructorRepositoryInterface;

final class FakeInstructorRepository implements InstructorRepositoryInterface
{
    /**
     * @var array<string, Instructor>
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

    /**
     * @return array<string, Instructor>
     */
    public function all(): array
    {
        return $this->instructors;
    }

    public function update(Instructor $instructor): void
    {
        if (!isset($this->instructors[$instructor->id()])) {
            return;
        }

        $this->instructors[$instructor->id()] = $instructor;
    }
}
