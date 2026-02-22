<?php

// YOU CAN ADD THINGS TO THIS FILE BUT NOT MODIFYING EXISTING CODE

use App\Domain\Model\Instructor;
use App\Domain\Model\User;
use App\Domain\UseCase\Course\Create;
use App\Domain\ValueObject\Password\Password;
use App\Infrastructure\Persistence\FakeCategoryRepository;
use App\Infrastructure\Persistence\FakeCourseRepository;
use App\Infrastructure\Persistence\FakeInstructorRepository;
use App\Infrastructure\Persistence\FakeUsersRepository;
use App\UI\Http\CreateCourseController;
use App\UI\Http\GetCourseController;

$courseRepository = new FakeCourseRepository();
$categoryRepository = new FakeCategoryRepository();
$instructorRepository = new FakeInstructorRepository();
$userRepository = new FakeUsersRepository();

$instructorRepository->add(Instructor::create(
    '764fab8c-f843-4fd5-978a-e0abeb5ad38d',
    'John Doe',
    'john.doe@edflex.com'
));

for ($i = 0; $i < 10; $i++) {
    $userRepository->add(User::create(
        id: sprintf('b69301b3-3010-4316-83c6-26eac38bcee%d', $i),
        name: 'User '.$i,
        email: sprintf('user%d@email.com', $i),
        username: 'Username '. $i,
        password: 'password1234',
        companyName: 'Company '. $i,
    ));
}

$categoryRepository->add(\App\Domain\Model\Category::create(
    id: 'b69301b3-3010-4316-83c6-26eac38bcee2',
    name: 'PHP',
));

$categoryRepository->add(\App\Domain\Model\Category::create(
    id: '11b6662d-0114-4a43-9ea8-b63e43af9d73',
    name: 'Backend',
));

$createCourseController = new CreateCourseController();
$createCourseController->__invoke([
    'id' => '0ab0bb5d-cda6-40b9-b7ea-7cb04a6fd648',
    'title' => 'Edflex technical test',
    'description' => 'This is a technical test for Edflex',
    'startDate' => '2024-03-11',
    'endDate' => '2054-03-11',
    'type' => 'online',
    'instructor' => '764fab8c-f843-4fd5-978a-e0abeb5ad38d',
    'categories' => ['11b6662d-0114-4a43-9ea8-b63e43af9d73', 'b69301b3-3010-4316-83c6-26eac38bcee2']
], new Create($courseRepository, $instructorRepository, $categoryRepository));

$getCourseController = new GetCourseController($courseRepository);
$getCourseController->__invoke('0ab0bb5d-cda6-40b9-b7ea-7cb04a6fd648');
