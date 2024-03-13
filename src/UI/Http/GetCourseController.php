<?php

// DO NOT MODIFY THIS FILE

namespace App\UI\Http;

use App\Domain\Model\Course;
use App\Domain\Persistence\CourseRepositoryInterface;

final readonly class GetCourseController
{
    public function __construct(private CourseRepositoryInterface $courseRepository)
    {
    }

    public function __invoke(string $id): ?Course
    {
        return $this->courseRepository->get($id);
    }
}
