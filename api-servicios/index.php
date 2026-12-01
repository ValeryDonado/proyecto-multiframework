<?php

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;

require __DIR__ . '/vendor/autoload.php';

$app = AppFactory::create();
$app->addRoutingMiddleware();
$app->addErrorMiddleware(true, true, true);

$app->get('/api/prueba', function (Request $request, Response $response) {
    $response->getBody()->write(json_encode(['mensaje' => 'La API funciona']));
    return $response->withHeader('Content-Type', 'application/json');
});

$app->run();