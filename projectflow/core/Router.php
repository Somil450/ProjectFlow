<?php

declare(strict_types=1);

namespace Core;

/**
 * HTTP Router - maps URL patterns to controller actions
 */
class Router
{
    private array $routes = [];
    private array $namedRoutes = [];
    private array $middlewares = [];

    public function get(string $path, array|string $handler, ?string $name = null, array $middleware = []): void
    {
        $this->addRoute('GET', $path, $handler, $name, $middleware);
    }

    public function post(string $path, array|string $handler, ?string $name = null, array $middleware = []): void
    {
        $this->addRoute('POST', $path, $handler, $name, $middleware);
    }

    public function put(string $path, array|string $handler, ?string $name = null, array $middleware = []): void
    {
        $this->addRoute('PUT', $path, $handler, $name, $middleware);
    }

    public function delete(string $path, array|string $handler, ?string $name = null, array $middleware = []): void
    {
        $this->addRoute('DELETE', $path, $handler, $name, $middleware);
    }

    private function addRoute(string $method, string $path, array|string $handler, ?string $name, array $middleware): void
    {
        $pattern = $this->pathToRegex($path);
        $route = [
            'method'     => $method,
            'path'       => $path,
            'pattern'    => $pattern,
            'handler'    => $handler,
            'middleware' => $middleware,
            'params'     => $this->extractParamNames($path),
        ];
        $this->routes[] = $route;
        if ($name) {
            $this->namedRoutes[$name] = $path;
        }
    }

    private function pathToRegex(string $path): string
    {
        // Convert {param} to named capture groups
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $path);
        return '#^' . $pattern . '$#';
    }

    private function extractParamNames(string $path): array
    {
        preg_match_all('/\{([a-zA-Z_]+)\}/', $path, $matches);
        return $matches[1];
    }

    public function dispatch(string $method, string $uri): void
    {
        // Handle method override via _method POST field
        if ($method === 'POST' && isset($_POST['_method'])) {
            $override = strtoupper($_POST['_method']);
            if (in_array($override, ['PUT', 'PATCH', 'DELETE'])) {
                $method = $override;
            }
        }

        // Strip query string
        $uri = strtok($uri, '?');
        $uri = '/' . trim($uri, '/');

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            if (preg_match($route['pattern'], $uri, $matches)) {
                // Extract named params
                $params = [];
                foreach ($route['params'] as $name) {
                    $params[$name] = $matches[$name] ?? null;
                }

                // Run middleware
                foreach ($route['middleware'] as $mw) {
                    $middleware = new $mw();
                    $middleware->handle();
                }

                // Dispatch handler
                $handler = $route['handler'];
                if (is_array($handler)) {
                    [$controllerClass, $actionMethod] = $handler;
                    $controller = new $controllerClass();
                    $controller->$actionMethod($params);
                } elseif (is_callable($handler)) {
                    $handler($params);
                }
                return;
            }
        }

        // No route matched
        http_response_code(404);
        include BASE_PATH . '/app/views/errors/404.php';
    }

    public function url(string $name, array $params = []): string
    {
        if (!isset($this->namedRoutes[$name])) {
            throw new \InvalidArgumentException("Route '{$name}' not found.");
        }
        $path = $this->namedRoutes[$name];
        foreach ($params as $key => $value) {
            $path = str_replace('{' . $key . '}', (string) $value, $path);
        }
        return rtrim(env('APP_URL', ''), '/') . $path;
    }
}
