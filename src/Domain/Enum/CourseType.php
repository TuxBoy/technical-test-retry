<?php

namespace App\Domain\Enum;

enum CourseType: string
{
    case Online = 'online';
    case IN_PERSON = 'in_person';
    case Blended = 'blended';
}
