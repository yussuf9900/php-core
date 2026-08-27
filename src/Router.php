<?php

declare(strict_types=1);

namespace Yussuf\Core;

class Router
{
    private array $routes = [
        'GET' => [],
        'POST' => [],
        'PUT' => [],
        'DELETE' => [],
    ];

    public function __construct(array $routes = [])
    {
        if (!empty($routes)) {
            $this->routes = array_replace_recursive($this->routes, $routes);
        }
    }

    public function get(string $uri, string $controller, string $action): self
    {
        return $this->addRoute('GET', $uri, $controller, $action);
    }

    public function post(string $uri, string $controller, string $action): self
    {
        return $this->addRoute('POST', $uri, $controller, $action);
    }

    public function addRoute(string $method, string $uri, string $controller, string $action): self
    {
        $method = strtoupper($method);
        $this->routes[$method][$uri] = [
            'controller' => $controller,
            'action' => $action
        ];
        return $this;
    }

    public function loadRoutes(array $routes): self
    {
        $this->routes = array_replace_recursive($this->routes, $routes);
        return $this;
    }

    public function getRoutes(): array
    {
        return $this->routes;
    }

    public function redirection(?Request $request = null): void
    {
        $request = $request ?? Request::fromGlobals();
        $uri = parse_url($request->getUri(), PHP_URL_PATH) ?? '/';
        $method = $request->getMethod();

        if (!isset($this->routes[$method][$uri])) {
            if (isset($this->routes['GET'][$uri])) {
                $route = $this->routes['GET'][$uri];
            } else {
                http_response_code(404);
                echo "Page introuvable";
                exit;
            }
        } else {
            $route = $this->routes[$method][$uri];
        }

        $controllerClass = $route['controller'];
        $action = $route['action'];

        if (class_exists($controllerClass)) {
            $controllerInstance = new $controllerClass();

            if (method_exists($controllerInstance, $action)) {
                $controllerInstance->$action($request);
            } else {
                http_response_code(500);
                echo "Erreur : La méthode '$action' est introuvable.";
            }
        } else {
            http_response_code(404);
            echo "Erreur : Le contrôleur '$controllerClass' est introuvable.";
        }
    }
}
