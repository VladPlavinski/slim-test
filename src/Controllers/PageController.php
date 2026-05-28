<?php

namespace Src\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Src\Models\UserModel;

class PageController
{

    private UserModel $userModel;

    public function __construct($userModel)
    {
        $this->userModel = $userModel;
    }

    public function registerPage(Request $request, Response $response): Response
    {
        $html = $this->renderTemplate('register', 'Регистрация');
        $response->getBody()->write($html);
        return $response;
    }

    private function renderTemplate(string $name, string $title = "Slim", $data = []): string
    {
        session_start();
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);
        extract($data);
        ob_start();
        include __DIR__ . "/../../app/templates/header.php";
        include __DIR__ . "/../../app/templates/{$name}.php";
        include __DIR__ . "/../../app/templates/footer.php";
        return ob_get_clean();
    }

    public function authPage(Request $request, Response $response): Response
    {
        $html = $this->renderTemplate('auth', 'Авторизация');
        $response->getBody()->write($html);
        return $response;
    }

    public function personalPage(Request $request, Response $response): Response
    {
        $cookies = $request->getCookieParams();
        $token = $cookies['auth_token'] ?? null;
        $user = $this->userModel->findBySmt($token, 'token');

        $data = [
            'userLogin' => $user['login'],
            'userId' => $user['id'],
        ];
        $html = $this->renderTemplate('personal', 'Личный кабинет', $data);
        $response->getBody()->write($html);
        return $response;
    }
}