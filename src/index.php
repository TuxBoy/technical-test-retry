<?php

// DO NOT MODIFY THIS FILE

require_once 'vendor/autoload.php';
require_once 'src/bootstrap.php';

use App\Domain\Persistence\CategoryRepositoryInterface;
use App\Domain\Persistence\CourseRepositoryInterface;
use App\Domain\Persistence\InstructorRepositoryInterface;
use Symfony\Component\HttpClient\HttpClient;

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

    $port = 8010;

    @exec("php -S localhost:{$port} -t src src/router.php > /dev/null 2>&1 &");
    usleep(800000); // 800ms

    $client = HttpClient::create(['timeout' => 5]);

    try {
        $response = $client->request('GET', "http://localhost:{$port}/courses");

        if (200 === $response->getStatusCode()) {
            echo '✅ GET /courses' . PHP_EOL;
        } else {
            $testIsValid = false;

            echo '❌ GET /courses' . PHP_EOL;
        }
    } catch (Throwable) {
        $testIsValid = false;

        echo '❌ GET /courses' . PHP_EOL;
    }

    try {
        $response = $client->request('GET', "http://localhost:{$port}/users");

        if (200 === $response->getStatusCode()) {
            echo '✅ GET /users' . PHP_EOL;
        } else {
            $testIsValid = false;

            echo '❌ GET /users' . PHP_EOL;
        }
    } catch (Throwable) {
        $testIsValid = false;

        echo '❌ GET /users' . PHP_EOL;
    }

    echo PHP_EOL;

    if ($testIsValid) {
        echo '🎉 All tests passed!' . PHP_EOL;
    } else {
        echo '❌ Some tests failed' . PHP_EOL;
    }
}
