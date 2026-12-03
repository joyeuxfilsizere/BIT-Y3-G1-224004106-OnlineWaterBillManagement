<?php

declare(strict_types=1);

namespace App\Support;

use RuntimeException;

/**
 * Maps URL paths and HTTP methods to controller actions.
 */
final class Router
{
    /** @var array<string, array{class: class-string, method: string}> */
    private array $routes = [];

    public function get(string $path, string $class, string $method): self
    {
        return $this->add('GET', $path, $class, $method);
    }

    public function post(string $path, string $class, string $method): self
    {
        return $this->add('POST', $path, $class, $method);
    }

    /**
     * Registers POST routes that are selected by the submitted action field.
     *
     * @param array<string, array{class: class-string, method: string}> $actions
     */
    public function postActions(string $path, array $actions): self
    {
        foreach ($actions as $action => $handler) {
            $this->routes['POST ' . $path . '#' . $action] = $handler;
        }

        return $this;
    }

    public function dispatch(string $method, string $path, string $action = ''): void
    {
        $method = strtoupper($method);
        if ($method === 'HEAD') {
            $method = 'GET';
        }

        $key = $method . ' ' . $path;
        if ($action !== '') {
            $key .= '#' . $action;
        }

        $handler = $this->routes[$key] ?? null;
        if ($handler === null && $action === '') {
            $handler = $this->routes[$key . '#'] ?? null;
        }

        if ($handler === null) {
            http_response_code(404);
            echo 'Not found';
            return;
        }

        $class = $handler['class'];
        $methodName = $handler['method'];

        if (!class_exists($class) || !method_exists($class, $methodName)) {
            throw new RuntimeException('Route handler is not available.');
        }

        (new $class())->{$methodName}();
    }

    private function add(string $method, string $path, string $class, string $methodName): self
    {
        $this->routes[$method . ' ' . $path] = [
            'class'  => $class,
            'method' => $methodName,
        ];

        return $this;
    }
}
