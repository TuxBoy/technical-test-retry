<?php

// YOU CAN ADD THINGS TO THIS FILE BUT NOT MODIFYING EXISTING CODE

require_once 'vendor/autoload.php';

use App\Domain\Model\Instructor;
use App\Domain\Persistence\CategoryRepositoryInterface;
use App\Domain\Persistence\CourseRepositoryInterface;
use App\Domain\Persistence\InstructorRepositoryInterface;
use App\Infrastructure\Persistence\FakeCategoryRepository;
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
$categoryRepository = new FakeCategoryRepository();
$instructorRepository = new FakeInstructorRepository();
$instructorRepository->add($instructor);

$createCourseController = new CreateCourseController($courseRepository, $instructorRepository, $categoryRepository);
$createCourseController->__invoke([
    'id' => '0ab0bb5d-cda6-40b9-b7ea-7cb04a6fd648',
    'title' => 'Edflex technical test',
    'description' => 'This is a technical test for Edflex',
    'startDate' => '2024-03-11',
    'endDate' => '2054-03-11',
    'type' => 'online',
    'instructor' => '764fab8c-f843-4fd5-978a-e0abeb5ad38d',
    'categories' => ['11b6662d-0114-4a43-9ea8-b63e43af9d73', 'b69301b3-3010-4316-83c6-26eac38bcee2']
]);

$getCourseController = new GetCourseController($courseRepository);
$getCourseController->__invoke('0ab0bb5d-cda6-40b9-b7ea-7cb04a6fd648');

// DO NOT MODIFY THIS PART

validateTest($courseRepository, $categoryRepository, $instructorRepository);

function validateTest(
    CourseRepositoryInterface $courseRepository,
    CategoryRepositoryInterface $categoryRepository,
    InstructorRepositoryInterface $instructorRepository
): void {
    $testIsValid = true;

    echo PHP_EOL;
    echo 'Validating test...' . PHP_EOL;

    $course = $courseRepository->get('0ab0bb5d-cda6-40b9-b7ea-7cb04a6fd648');
    $category1 = $categoryRepository->get('11b6662d-0114-4a43-9ea8-b63e43af9d73');
    $category2 = $categoryRepository->get('b69301b3-3010-4316-83c6-26eac38bcee2');
    $instructor = $instructorRepository->get('764fab8c-f843-4fd5-978a-e0abeb5ad38d');
    $categoryByName = $categoryRepository->getByName('Backend');

    if (null === $course) {
        $testIsValid = false;

        echo '❌ Course not found' . PHP_EOL;
    } else {
        echo '✅ Course found' . PHP_EOL;
    }

    if (null === $category1) {
        $testIsValid = false;

        echo '❌ Category Backend not found' . PHP_EOL;
    } elseif (!in_array($course, $category1->courses(), true)) {
        $testIsValid = false;

        echo '❌ Course not added to category Backend' . PHP_EOL;
    } else {
        echo '✅ Category Backend found and course well added' . PHP_EOL;
    }

    if (null === $category2) {
        $testIsValid = false;

        echo '❌ Category PHP not found' . PHP_EOL;
    } elseif (!in_array($course, $category2->courses(), true)) {
        $testIsValid = false;

        echo '❌ Course not added to category PHP' . PHP_EOL;
    } else {
        echo '✅ Category PHP found and course well added' . PHP_EOL;
    }

    if (!in_array($course, $instructor?->courses() ?: [], true)) {
        $testIsValid = false;

        echo '❌ Course not added to instructor' . PHP_EOL;
    } else {
        echo '✅ Course added to instructor' . PHP_EOL;
    }

    if (null === $categoryByName) {
        $testIsValid = false;

        echo '❌ Category Backend not found by name' . PHP_EOL;
    } else {
        echo '✅ Category Backend found by name' . PHP_EOL;
    }

    echo PHP_EOL;

    if ($testIsValid) {
        echo '🎉 All tests passed!' . PHP_EOL;
    } else {
        echo '❌ Some tests failed' . PHP_EOL;
    }
}
