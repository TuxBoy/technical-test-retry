<?php

declare(strict_types=1);

namespace App\Domain\Model;

use App\Domain\Enum\CourseType;
use App\Domain\Exception\CourseException;
use DateTime;

class Course
{
    private array $students = [];

    private function __construct(
        private string $id,
        private string $title,
        private string $description,
        private readonly \DateTimeInterface $startDate,
        private \DateTimeInterface $endDate,
        private Instructor $instructor,
        private CourseType $type,
    ) {
    }

    public static function create(
        string $id,
        string $name,
        string $description,
        \DateTimeInterface $startDate,
        \DateTimeInterface $endDate,
        Instructor $instructor,
        CourseType $type,
    ): self {
        if ($startDate >= $endDate) {
            throw CourseException::invalidCourseDateException();
        }

        return new self($id, $name, $description, $startDate, $endDate, $instructor, $type);
    }

    public function addStudent($student)
    {
        $this->students[] = $student;
    }

    public function removeStudent($student)
    {
        $key = array_search($student, $this->students);
        if ($key !== false) {
            unset($this->students[$key]);
        }
    }

    public function id(): string
    {
        return $this->id;
    }

    public function getInstructor(): Instructor
    {
        return $this->instructor;
    }

    public function getId(): string
    {
        return $this->id;
    }
}