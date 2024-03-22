<?php

// DO NOT MODIFY THIS FILE

namespace App\Domain\Persistence;

use App\Domain\Model\Instructor;

interface InstructorRepositoryInterface extends RepositoryInterface
{
    public function add(Instructor $instructor): void;

    public function get(string $id): ?Instructor;

    public function update(Instructor $instructor): void;
}
