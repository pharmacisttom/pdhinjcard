<?php

namespace App\Core;

class Router {
    private $routes = [];

    public function get($route, $callback) {
        $this->addRoute('GET', $route, $callback);
    }

    public function post($route, $callback) {
        $this->addRoute('POST', $route, $callback);
    }

    public function put($route, $callback) {
        $this->addRoute('PUT', $route, $callback);
    }

    public function delete($route, $callback) {
        $this->addRoute('DELETE', $route, $callback);
    }

    private function addRoute($method, $route, $callback) {
        // Convert route variables {param} to regex
        $routeRegex = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<\1>[a-zA-Z0-9_-]+)', $route);
        $routeRegex = "#^" . $routeRegex . "$#";
        
        $this->routes[] = [
            'method' => $method,
            'route' => $route,
            'regex' => $routeRegex,
            'callback' => $callback
        ];
    }

    public function dispatch($requestMethod, $requestUri) {
        // Remove query string from URI
        $requestUri = explode('?', $requestUri)[0];
        
        // Base path handling if running in a subdirectory
        $basePath = '/pdhinjcard';
        if (strpos($requestUri, $basePath) === 0) {
            $requestUri = substr($requestUri, strlen($basePath));
        }
        
        if (empty($requestUri)) {
            $requestUri = '/';
        }

        foreach ($this->routes as $route) {
            if ($route['method'] === $requestMethod) {
                if (preg_match($route['regex'], $requestUri, $matches)) {
                    // Extract named parameters
                    $params = [];
                    foreach ($matches as $key => $value) {
                        if (is_string($key)) {
                            $params[$key] = $value;
                        }
                    }

                    // Execute callback
                    if (is_array($route['callback'])) {
                        // Controller array e.g., [Controller::class, 'method']
                        $controllerName = $route['callback'][0];
                        $methodName = $route['callback'][1];
                        $controller = new $controllerName();
                        return call_user_func_array([$controller, $methodName], $params);
                    } else if (is_callable($route['callback'])) {
                        // Closure
                        return call_user_func_array($route['callback'], $params);
                    }
                }
            }
        }

        // 404 Not Found
        http_response_code(404);
        echo "404 Not Found";
    }
}
