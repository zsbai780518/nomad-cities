<?php
/**
 * Simple Router
 * 轻量级路由，支持 GET/POST，参数绑定
 */
class Router
{
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    public function post(string $path, callable $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    private function addRoute(string $method, string $path, callable $handler): void
    {
        $this->routes[$method][] = [
            'pattern' => $this->compilePattern($path),
            'handler' => $handler,
            'path'    => $path,
        ];
    }

    private function compilePattern(string $path): string
    {
        // Convert /city/{id} to regex
        $pattern = preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $path);
        return '#^' . $pattern . '$#';
    }

    /**
     * 匹配路由并执行
     */
    public function dispatch(string $method, string $uri): void
    {
        $uri = '/' . ltrim($uri, '/');
        if (!isset($this->routes[$method])) {
            $this->notFound();
        }

        foreach ($this->routes[$method] as $route) {
            if (preg_match($route['pattern'], $uri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                call_user_func($route['handler'], $params);
                return;
            }
        }
        $this->notFound();
    }

    private function notFound(): void
    {
        http_response_code(404);
        echo '<h1>404 - 页面未找到</h1>';
    }
}
