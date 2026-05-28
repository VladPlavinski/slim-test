<?php

use Src\Controllers\PageController;
use Src\Controllers\AssetsController;
use Src\Controllers\AuthController;
use Src\Middleware\AuthRedirect;
use Src\Middleware\GuestRedirect;

$pageController = new PageController($userModel);
$app->get('/', function ($request, $response, $args) use ($pageController) {
    return $pageController->registerPage($request, $response, $args);
})
    ->add(new AuthRedirect($userModel, '/cabinet'));
$app->get('/login', function ($request, $response, $args) use ($pageController) {
    return $pageController->authPage($request, $response, $args);
})
    ->add(new AuthRedirect($userModel, '/cabinet'));
$app->get('/cabinet', function ($request, $response, $args) use ($pageController) {
    return $pageController->personalPage($request, $response, $args);
})
    ->add(new GuestRedirect($userModel, '/login'));

$authController = new AuthController($userModel);
$app->post('/login', function ($request, $response, $args) use ($authController) {
    return $authController->login($request, $response, $args);
});
$app->post('/logout', function ($request, $response, $args) use ($authController) {
    return $authController->logout($request, $response, $args);
});

$app->get('/assets/css/{filename}', [AssetsController::class, 'cssFile']);
$app->get('/assets/js/{filename}', [AssetsController::class, 'jsFile']);