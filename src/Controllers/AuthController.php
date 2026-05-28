<?php

namespace Src\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Src\Models\UserModel;
class AuthController
{

    private UserModel $userModel;

    public function __construct($userModel)
    {
        $this->userModel = $userModel;
    }

    public function login(Request $request, Response $response, $args)
    {
        $data = $request->getParsedBody();
        $login = $data['login'] ?? '';
        $password = $data['password'] ?? '';

        if (empty($login) || empty($password)) {
            session_start();
            $_SESSION['error'] = 'Заполните все поля';
            return $response->withHeader('Location', '/login')->withStatus(302);
        }

        $user = $this->userModel->findBySmt($login, 'login');

        if (!$user || !password_verify($password, $user['password'])) {
            session_start();
            $_SESSION['error'] = 'Неверный логин или пароль';
            return $response->withHeader('Location', '/login')->withStatus(302);
        }
        $token = bin2hex(random_bytes(32));
        $this->userModel->setAuthToken($token, $user['id']);

        $response = $response->withAddedHeader('Set-Cookie',
            "auth_token={$token}; Path=/; HttpOnly; SameSite=Strict;"
        );

        return $response->withHeader('Location', '/cabinet')->withStatus(302);
    }

    public function register(Request $request, Response $response, $args)
    {
        $data = json_decode($request->getBody()->getContents(), true);
        $login = $data['login'] ?? '';
        $password = $data['password'] ?? '';

        $errors = $this->getErrors($login, $password);

        if (!empty($errors)) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'errors' => $errors
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }

        $userId = $this->userModel->create($login, $password);

        if ($userId) {
            $response->getBody()->write(json_encode([
                'success' => true,
                'redirect' => '/login'
            ]));
            return $response->withHeader('Content-Type', 'application/json');
        }

        $response->getBody()->write(json_encode([
            'success' => false,
            'errors' => ['Ошибка при регистрации']
        ]));
        return $response->withHeader('Content-Type', 'application/json')->withStatus(500);
    }

    private function getErrors($login, $password): array
    {
        $errors = [];
        if (strlen($login) < 2 || strlen($login) > 20) {
            $errors[] = 'Логин должен быть не менее 2 и не более 20 символов';
        }
        if (ctype_digit($password) || ctype_alpha($password) || strlen($password) < 5) {
            $errors[] = 'Пароль должен быть не менее 5 символов и состоять из букв и цифр';
        }
        if ($this->userModel->findBySmt($login, 'login')) {
            $errors[] = 'Пользователь с таким логином уже существует';
        }
        return $errors;
    }

    public function logout(Request $request, Response $response, $args)
    {
        $data = $request->getParsedBody();
        $userId = $data['user_id'] ?? null;

        $cookies = $request->getCookieParams();
        $token = $cookies['auth_token'] ?? null;

        if ($userId && $token) {
            $user = $this->userModel->findBySmt($userId, 'id');
            $hashedToken = hash('sha256', $token);

            if ($user && $user['token'] == $hashedToken) {
                $this->userModel->clearAuthToken($userId);
            }
        }

        $response = $response->withAddedHeader('Set-Cookie',
            "auth_token=; Path=/; Expires=Thu, 01 Jan 1970 00:00:00 GMT; HttpOnly; SameSite=Strict"
        );

        return $response->withHeader('Location', '/login')->withStatus(302);
    }
}