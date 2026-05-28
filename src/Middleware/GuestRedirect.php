<?php

namespace Src\Middleware;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Src\Models\UserModel;

class GuestRedirect
{
    private UserModel $userModel;
    private string $redirectUrl;

    public function __construct(UserModel $userModel, string $redirectUrl = '/login')
    {
        $this->userModel = $userModel;
        $this->redirectUrl = $redirectUrl;
    }

    public function __invoke(Request $request, RequestHandler $handler): Response
    {
        $cookies = $request->getCookieParams();

        if (!isset($cookies['auth_token'])) {
            $response = new \Slim\Psr7\Response();
            return $response->withHeader('Location', $this->redirectUrl)->withStatus(302);
        }

        $user = $this->userModel->findBySmt($cookies['auth_token'], 'token');

        if (!$user) {
            $response = new \Slim\Psr7\Response();
            return $response->withHeader('Location', $this->redirectUrl)->withStatus(302);
        }

        $request = $request->withAttribute('user', $user);

        return $handler->handle($request);
    }

}