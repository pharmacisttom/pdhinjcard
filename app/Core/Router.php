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

    public function dispatch($requestMethod = null, $requestUri = null) {
        $requestMethod = $requestMethod ?? $_SERVER['REQUEST_METHOD'] ?? 'GET';
        
        // 1. Check query parameter ?r= (Works 100% on any server without mod_rewrite!)
        if (!empty($_GET['r'])) {
            $routePath = '/' . ltrim($_GET['r'], '/');
        } 
        // 2. Check PATH_INFO e.g. /index.php/login
        elseif (!empty($_SERVER['PATH_INFO'])) {
            $routePath = '/' . ltrim($_SERVER['PATH_INFO'], '/');
        } 
        // 3. Fallback to REQUEST_URI
        else {
            $rawUri = $requestUri ?? $_SERVER['REQUEST_URI'] ?? '/';
            $rawUri = explode('?', $rawUri)[0];
            
            $basePaths = [
                '/pdhinjcard/index.php',
                '/pdhinjcard/public/index.php',
                '/pdhinjcard/public',
                '/pdhinjcard',
                '/index.php',
                '/public'
            ];
            
            foreach ($basePaths as $bp) {
                if (strpos($rawUri, $bp) === 0) {
                    $rawUri = substr($rawUri, strlen($bp));
                    break;
                }
            }
            
            $routePath = empty($rawUri) ? '/' : '/' . ltrim($rawUri, '/');
        }

        foreach ($this->routes as $route) {
            if ($route['method'] === $requestMethod) {
                if (preg_match($route['regex'], $routePath, $matches)) {
                    // Extract named parameters
                    $params = [];
                    foreach ($matches as $key => $value) {
                        if (is_string($key)) {
                            $params[$key] = $value;
                        }
                    }

                    // Execute callback
                    if (is_array($route['callback'])) {
                        $controllerName = $route['callback'][0];
                        $methodName = $route['callback'][1];
                        $controller = new $controllerName();
                        return call_user_func_array([$controller, $methodName], $params);
                    } else if (is_callable($route['callback'])) {
                        return call_user_func_array($route['callback'], $params);
                    }
                }
            }
        }

        // 404 Not Found
        http_response_code(404);
        echo "<div style='font-family: sans-serif; text-align: center; margin-top: 50px;'>";
        echo "<h2>404 Not Found</h2>";
        echo "<p>ไม่พบหน้าที่ร้องขอ: " . htmlspecialchars($routePath) . "</p>";
        echo "<a href='/pdhinjcard/index.php'>กลับหน้าหลัก</a>";
        echo "</div>";
    }
}
