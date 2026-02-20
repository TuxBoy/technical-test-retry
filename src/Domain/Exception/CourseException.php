<?php

declare(strict_types=1);

namespace App\Domain\Exception;

final class CourseException extends \InvalidArgumentException
{
    public static function invalidCourseDateException(): self
    {
        return new self(message: 'The start date must be before the end date.');
    }
}