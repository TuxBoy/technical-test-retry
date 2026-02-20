<?php

namespace App\Infrastructure\Persistence;

use App\Domain\Model\Course;
use App\Domain\Persistence\CourseRepositoryInterface;

class FakeCourseRepository implements CourseRepositoryInterface
{
    /**
     * @var array<Course>
     */
    private array $courses = [];

    public function add(Course $course): void
    {
        $this->courses[] = $course;
    }

    public function remove(object $course): void
    {
        $key = array_search($course, $this->courses);
        if ($key !== false) {
            unset($this->courses[$key]);
        }
    }

    public function get(string $id): ?Course
    {
        foreach ($this->courses as $course) {
            if ($course->getId() === $id) {
                return $course;
            }
        }

        return null;
    }

    /**
     * @return array<Course>
     */
    public function all(): array
    {
        return $this->courses;
    }
}
