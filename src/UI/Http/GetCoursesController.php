<?php

declare(strict_types=1);

namespace App\UI\Http;

use App\Domain\Persistence\CourseRepositoryInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

final readonly class GetCoursesController
{
    public function __construct(private CourseRepositoryInterface $courseRepository)
    {
    }

    public function __invoke(): JsonResponse
    {
        $courses = $this->courseRepository->all();

        return new JsonResponse($courses);
    }
}