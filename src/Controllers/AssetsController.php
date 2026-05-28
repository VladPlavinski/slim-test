<?php

namespace Src\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class AssetsController
{
    public function cssFile(Request $request, Response $response, $args): Response
    {
        $filename = $args['filename'];
        $filePath = __DIR__ . '/../../assets/css/' . $filename;

        if (file_exists($filePath)) {
            $response->getBody()->write(file_get_contents($filePath));
            return $response->withHeader('Content-Type', 'text/css');
        }
        return $response->withStatus(404);
    }
    public function jsFile(Request $request, Response $response, $args): Response
    {
        $filename = $args['filename'];
        $filePath = __DIR__ . '/../../assets/js/' . $filename;

        if (file_exists($filePath)) {
            $response->getBody()->write(file_get_contents($filePath));
            return $response->withHeader('Content-Type', 'application/javascript');
        }
        return $response->withStatus(404);
    }
}