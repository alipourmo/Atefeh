<?php

declare(strict_types=1);

namespace App\Core;

/** Simple pattern router: '/products/{slug}' */
final class Router
{
    /** @var list<array{method:string,pattern:string,regex:string,handler:array{0:class-string,1:string}}> */
    private array $routes = [];

    /** @param array{0:class-string,1:string} $handler */
    public function add(string $method, string $pattern, array $handler): void
    {
        // Splat params first: {path...} matches multiple segments.
        $regex = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\.\.\.\}#', '(?P<$1>.+)', $pattern);
        $regex = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $regex);
        $this->routes[] = [
            'method' => strtoupper($method),
            'pattern' => $pattern,
            'regex' => '#^' . $regex . '$#u',
            'handler' => $handler,
        ];
    }

    /** @param array{0:class-string,1:string} $handler */
    public function get(string $pattern, array $handler): void
    {
        $this->add('GET', $pattern, $handler);
    }

    /** @param array{0:class-string,1:string} $handler */
    public function post(string $pattern, array $handler): void
    {
        $this->add('POST', $pattern, $handler);
    }

    /**
     * @return array{handler:array{0:class-string,1:string},params:array<string,string>}|null
     */
    public function match(string $method, string $path): ?array
    {
        $method = strtoupper($method);
        $pathMatched = false;
        foreach ($this->routes as $route) {
            if (!preg_match($route['regex'], $path, $m)) {
                continue;
            }
            $pathMatched = true;
            if ($route['method'] !== $method) {
                continue;
            }
            $params = [];
            foreach ($m as $k => $v) {
                if (is_string($k)) {
                    $params[$k] = rawurldecode($v);
                }
            }
            return ['handler' => $route['handler'], 'params' => $params];
        }
        // Path exists but method not allowed
        if ($pathMatched) {
            return ['handler' => [Controller::class, 'methodNotAllowed'], 'params' => []];
        }
        return null;
    }
}
