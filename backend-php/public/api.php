<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
use App\Bootstrap;
use App\Controller\SubscriptionController;
use App\Http\Request;
use App\Http\Response;
use App\Http\Router;
use App\Repository\SubscriberRepository;

// CORS
$origin = $_SERVER['HTTP_ORIGIN'] ?? '*';
header('Access-Control-Allow-Origin: *');
header('Vary: Origin');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
header('Access-Control-Max-Age: 86400');

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

Bootstrap::init();
$repo = new SubscriberRepository();
$controller = new SubscriptionController($repo);

$router = new Router();
$router->get('/api/stats', [$controller, 'stats']);
$router->post('/api/subscribe', [$controller, 'subscribe']);

$request = new Request();
if ($router->dispatch($request)) {
    exit;
}

Response::json(['error' => 'Not Found'], 404);

