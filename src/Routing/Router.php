<?php

namespace Severyak\LearningGuestbook\Routing;

use Severyak\LearningGuestbook\Interfaces\RouterInterface;

class Router implements RouterInterface
{
    private array $routes = [];

    public function get(string $path, callable|array $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    public function post(string $path, callable|array $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    public function dispatch(string $uri, string $method): void
    {
        $path = parse_url($uri, PHP_URL_PATH);

        if (!isset($this->routes[$method][$path])) {
            http_response_code(404);
            echo '404 Not Found';

            return;
        }

        $handler = $this->routes[$method][$path];

        if (is_array($handler)) {
            [$controller, $methodName] = $handler;
            $controller->$methodName();
        } else {
            $handler();
        }
    }

    private function addRoute(string $method, string $path, callable|array $handler): void
    {
        $this->routes[$method][$path] = $handler;
    }
}
