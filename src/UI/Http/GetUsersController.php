<?php

namespace App\UI\Http;

use App\Domain\Persistence\UserRepositoryInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

/**
 * TODO (Candidate): Implement a controller that fetches data from an external fixtures API
 * using Symfony HttpClient and returns as JSON these data: id, name, username, email, company name.
 * Use API: https://jsonplaceholder.typicode.com/users
 */
final class GetUsersController
{
    public function __invoke(UserRepositoryInterface $userRepository): JsonResponse
    {
        $users = $userRepository->all();

        return new JsonResponse($users);
    }
}
