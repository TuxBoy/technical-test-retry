<?php

// DO NOT MODIFY THIS FILE

require_once 'vendor/autoload.php';

use App\Domain\Model\Instructor;
use App\Infrastructure\Persistence\FakeCourseRepository;
use App\Infrastructure\Persistence\FakeInstructorRepository;
use App\UI\Http\CreateCourseController;
use App\UI\Http\GetCourseController;

$instructor = Instructor::create(
    '764fab8c-f843-4fd5-978a-e0abeb5ad38d',
    'John Doe',
    'john.doe@edflex.com'
);

$courseRepository = new FakeCourseRepository();
$instructorRepository = new FakeInstructorRepository();
$instructorRepository->add($instructor);

$createCourseController = new CreateCourseController($courseRepository, $instructorRepository);
$createCourseController->__invoke([
    'id' =>  '0ab0bb5d-cda6-40b9-b7ea-7cb04a6fd648',
    'title' => 'Edflex technical test',
    'description' => 'This is a technical test for Edflex',
    'startDate' => '2024-03-11',
    'endDate' => '2054-03-11',
    'instructorId' => '764fab8c-f843-4fd5-978a-e0abeb5ad38d',
    'type' => 'online'
]);

$getCourseController = new GetCourseController($courseRepository);

$course = $getCourseController->__invoke('0ab0bb5d-cda6-40b9-b7ea-7cb04a6fd648');

if (null === $course) {
    echo '❌ Course not found';
} else {
    echo '✅ Course found';
}
