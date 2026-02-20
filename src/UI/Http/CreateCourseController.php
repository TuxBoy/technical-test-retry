<?php

namespace App\UI\Http;

use App\Domain\Dto\CreateCourse;
use App\Domain\UseCase\Course\Create;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final readonly class CreateCourseController
{
    public function __invoke(array $request, Create $useCase): JsonResponse
    {
        try {
            $useCase(CreateCourse::requestToDto($request));

            return new JsonResponse(data: 'The course created successfully', status: Response::HTTP_CREATED);
        } catch (\Exception $exception) {
            die($exception->getMessage());
            return new JsonResponse($exception->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }
}