<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Request;
use App\Core\Router;
use App\Controllers\ContentController;
use App\Controllers\GameController;

$router  = new Router();
$content = new ContentController();
$game    = new GameController();

$router->get('health', fn() => new \App\Core\JsonResponse(['status' => 'ok'], 200));

$router->get('time', fn() => new \App\Core\JsonResponse([
    'status'    => 'ok',
    'timestamp' => date('Y-m-d H:i:s'),
], 200));

$router->get('lessons',  fn() => $content->getLessons());
$router->get('glossary', fn() => $content->getGlossary());
$router->post('validate-moves', fn(Request $req) => $game->validateMoves($req));

$request  = Request::capture();
$response = $router->dispatch($request);
$response->send();
