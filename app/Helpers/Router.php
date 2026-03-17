<?php
/**
 * Simple Router
 */

namespace App\Helpers;

class Router
{
    private static array $routes = [];

    public static function get(string $path, string $handler): void
    {
        self::$routes['GET'][$path] = $handler;
    }

    public static function post(string $path, string $handler): void
    {
        self::$routes['POST'][$path] = $handler;
    }

    public static function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = rtrim($uri, '/') ?: '/';

        // Exact match
        if (isset(self::$routes[$method][$uri])) {
            self::call(self::$routes[$method][$uri]);
            return;
        }

        // Pattern match with parameters
        foreach (self::$routes[$method] ?? [] as $route => $handler) {
            $pattern = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $route);
            if (preg_match('#^' . $pattern . '$#', $uri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                self::call($handler, $params);
                return;
            }
        }

        http_response_code(404);
        require __DIR__ . '/../../views/layouts/404.php';
    }

    private static function call(string $handler, array $params = []): void
    {
        [$controller, $method] = explode('@', $handler);
        $class = "App\\Controllers\\$controller";

        if (!class_exists($class)) {
            throw new \RuntimeException("Controller $class not found");
        }

        $instance = new $class();
        if (!method_exists($instance, $method)) {
            throw new \RuntimeException("Method $method not found in $class");
        }

        call_user_func_array([$instance, $method], $params);
    }
}
