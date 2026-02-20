<?php

// YOU CAN ADD THINGS TO THIS FILE BUT NOT MODIFYING EXISTING CODE

require_once 'vendor/autoload.php';
require_once 'src/bootstrap.php';

use App\UI\Http\GetCoursesController;
use App\UI\Http\GetUsersController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

$request = Request::createFromGlobals();
$path = $request->getPathInfo();
$method = $request->getMethod();

if ($method === 'GET' && $path === '/courses') {

    $controller = new GetCoursesController(new \App\Infrastructure\Persistence\FakeCourseRepository());
    $response = $controller();
} elseif ($method === 'GET' && $path === '/users') {
    $controller = new GetUsersController();
    $response = $controller->__invoke();
} else {
    $response = new Response(
        json_encode(['error' => 'Not Found', 'path' => $path], JSON_THROW_ON_ERROR),
        404,
        ['Content-Type' => 'application/json']
    );
}

$response->send();
