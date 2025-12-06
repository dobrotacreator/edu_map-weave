<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    public function dispatch(string $route): void
    {
        [$controllerName, $actionName] = $this->parseRoute($route);

        $controllerClass = 'App\\Controller\\' . $controllerName . 'Controller';

        if (!class_exists($controllerClass)) {
            http_response_code(404);
            echo 'Controller not found';
            return;
        }

        $controller = new $controllerClass();

        if (!method_exists($controller, $actionName)) {
            http_response_code(404);
            echo 'Action not found';
            return;
        }

        $controller->{$actionName}();
    }

    private function parseRoute(string $route): array
    {
        $parts = explode('/', trim($route, '/'));

        $controller = ucfirst($parts[0] ?? 'Map');
        $action = $parts[1] ?? 'index';

        return [$controller, $action];
    }
}

