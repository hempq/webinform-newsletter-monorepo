<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
use App\Bootstrap;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

Bootstrap::init();

$loader = new FilesystemLoader(__DIR__ . '/../templates');
$twig = new Environment($loader);

echo $twig->render('newsletter.twig', [
    'baseUrl' => $_ENV['APP_BASE_URL'] ?? ''
]);
