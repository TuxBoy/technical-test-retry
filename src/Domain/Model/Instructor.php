<?php

// DO NOT MODIFY THIS FILE

namespace App\Domain\Model;

final class Instructor
{
    /**
     * @var array<Course>
     */
    private array $courses = [];

    private function __construct(
        private readonly string $id,
        private readonly ?string $name,
        private readonly ?string $email
    ) {
    }

    public static function create(string $id, ?string $name, ?string $email): self
    {
        return new self($id, $name, $email);
    }

    public function id(): string
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function email(): string
    {
        return $this->email;
    }

    public function addCourse(Course $course): void
    {
        $this->courses[] = $course;
    }

    public function removeCourse(Course $course): void
    {
        $key = array_search($course, $this->courses, true);

        if (false !== $key) {
            unset($this->courses[$key]);
        }
    }

    /**
     * @return array<Course>
     */
    public function courses(): array
    {
        return $this->courses;
    }
}
