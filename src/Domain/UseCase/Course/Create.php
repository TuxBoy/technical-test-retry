<?php

declare(strict_types=1);

namespace App\Domain\UseCase\Course;

use App\Domain\Dto\CreateCourse;
use App\Domain\Enum\CourseType;
use App\Domain\Model\Course;
use App\Domain\Persistence\CategoryRepositoryInterface;
use App\Domain\Persistence\CourseRepositoryInterface;
use App\Domain\Persistence\InstructorRepositoryInterface;

final class Create
{
    public function __construct(
        private readonly CourseRepositoryInterface $courseRepository,
        private readonly InstructorRepositoryInterface $instructorRepository,
        private readonly CategoryRepositoryInterface $categoryRepository,
    ) {
    }

    public function __invoke(CreateCourse $createCourseData): void
    {
        $instructor = $this->instructorRepository->get($createCourseData->instructor);

        if (null === $instructor) {
            throw new \InvalidArgumentException('Instructor not found');
        }

        $course = Course::create(
            id: $createCourseData->id,
            name: $createCourseData->title,
            description: $createCourseData->description,
            startDate: new \DateTimeImmutable($createCourseData->startDate),
            endDate: new \DateTimeImmutable($createCourseData->endDate),
            instructor: $instructor,
            type: CourseType::tryFrom($createCourseData->type),
        );

        foreach ($createCourseData->categories as $categoryId) {
            $category = $this->categoryRepository->get($categoryId);
            if (null === $category) {
                throw new \InvalidArgumentException('Category not found');
            }

            $category->addCourse($course);
        }

        $instructor->addCourse($course);

        $this->courseRepository->add($course);
    }
}