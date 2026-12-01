<?php
declare(strict_types=1);

/** Tiny router: exact paths and {param} segments. */
final class Router
{
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, callable $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    private function add(string $method, string $path, callable $handler): void
    {
        $pattern = '#^' . preg_replace('#\{([a-z_]+)\}#', '(?P<$1>[a-z0-9\-]+)', rtrim($path, '/') ?: '/') . '$#';
        $this->routes[] = [$method, $pattern, $handler];
    }

    /** Returns handler output, or null when nothing matched. */
    public function dispatch(string $method, string $path): mixed
    {
        $path = rtrim($path, '/') ?: '/';
        $allowed = false;
        foreach ($this->routes as [$m, $pattern, $handler]) {
            if (!preg_match($pattern, $path, $matches)) {
                continue;
            }
            if ($m !== $method && !($method === 'HEAD' && $m === 'GET')) {
                $allowed = true;
                continue;
            }
            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            return $handler(...$params) ?? '';
        }
        if ($allowed) {
            http_response_code(405);
            return 'Method not allowed';
        }
        return null;
    }
}
