<?php

declare(strict_types=1);

namespace App\Http;

final class Router
{
    /** @var array<string, array<string, callable>> */
    private $routes = [
        'GET' => [],
        'POST' => [],
        'PUT' => [],
        'PATCH' => [],
        'DELETE' => [],
    ];

    public function get(string $path, callable $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, callable $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch(Request $request): bool
    {
        $method = strtoupper($request->getMethod());
        $path = $request->getPath();
        $handler = $this->routes[$method][$path] ?? null;
        if (!$handler) {
            return false;
        }
        $handler($request);
        return true;
    }
}
