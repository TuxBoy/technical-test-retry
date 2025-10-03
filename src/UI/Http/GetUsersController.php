<?php

namespace App\UI\Http;

use Symfony\Component\HttpFoundation\JsonResponse;

/**
 * TODO (Candidate): Implement a controller that fetches data from an external fixtures API
 * using Symfony HttpClient and returns as JSON these data: id, name, username, email, company name.
 * Use API: https://jsonplaceholder.typicode.com/users
 */
final class GetUsersController
{
    public function __invoke(): JsonResponse
    {
        return new JsonResponse(['error' => 'To be implemented'], 501);
    }
}
