<?php

namespace App\Domain\Persistence;

use App\Domain\Model\Course;

interface CourseRepositoryInterface extends RepositoryInterface
{
    public function add(Course $course): void;

    public function remove(Course $course): void;

    public function get(string $id): ?Course;

}
