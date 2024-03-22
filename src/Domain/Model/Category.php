<?php

// DO NOT MODIFY THIS FILE

namespace App\Domain\Model;

final class Category
{
    /**
     * @var array<string, Course>
     */
    private array $courses = [];

    private function __construct(
        private readonly string $id,
        private readonly ?string $name
    ) {
    }

    public static function create(string $id, ?string $name): self
    {
        return new self($id, $name);
    }

    public function id(): string
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function addCourse(Course $course): void
    {
        $this->courses[$course->id()] = $course;
    }

    public function removeCourse(Course $course): void
    {
        if (array_key_exists($course->id(), $this->courses)) {
            unset($this->courses[$course->id()]);
        }
    }

    /**
     * @return array<string, Course>
     */
    public function courses(): array
    {
        return $this->courses;
    }
}
