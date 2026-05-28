<?php
use Src\Controllers\AuthController;

$authController = new AuthController($userModel);
$app->post('/api/register', function ($request, $response, $args) use ($authController) {
    return $authController->register($request, $response, $args);
});