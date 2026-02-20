<?php

declare(strict_types=1);

namespace App\Domain\Dto;

use DateTime;

final readonly class CreateCourse
{
    public function __construct(
        public string $id,
        public string $title,
        public string $description,
        public string $startDate,
        public string $endDate,
        public string $instructor,
        public string $type,
        /** string[] */
        public array $categories,
    ) {
    }

    public static function requestToDto(array $request): self
    {
        return new self(
            id: $request['id'],
            title: $request['title'],
            description: $request['description'],
            startDate: $request['startDate'],
            endDate: $request['endDate'],
            instructor: $request['instructor'],
            type: $request['type'],
            categories: $request['categories'],
        );
    }
}