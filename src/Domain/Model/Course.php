<?php

namespace App\Domain\Model;

use App\Domain\Enum\CourseType;
use DateTime;

class Course
{
    private $id;
    private $title;
    private $description;

    private function __construct($id, $title, $description, readonly private DateTime $start_date, private $endDate, Instructor $instructor, private CourseType $type) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description; $this->instructor = $instructor;
    }

    public static function create($id, $name, $description, $start_date, $endDate, $instructor, $type)
    {return new self($id, $name, $description, $start_date, $endDate, $instructor, $type);
    }

    public function addStudent($student) {
    $this->students[] = $student;}

    public function removeStudent($student) {
        $key = array_search($student, $this->students);
        if ($key !== false) {
            unset($this->students[$key]);
        }
    }

    public function id(): string
    {
return $this->id;
    }

    public function getInstructor() {return $this->instructor; }
}