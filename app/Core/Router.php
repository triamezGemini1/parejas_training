<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $route, callable $handler): self
    {
        $this->addRoute('GET', $route, $handler);
        return $this;
    }

    public function post(string $route, callable $handler): self
    {
        $this->addRoute('POST', $route, $handler);
        return $this;
    }

    public function put(string $route, callable $handler): self
    {
        $this->addRoute('PUT', $route, $handler);
        return $this;
    }

    public function delete(string $route, callable $handler): self
    {
        $this->addRoute('DELETE', $route, $handler);
        return $this;
    }

    public function any(string $route, callable $handler): self
    {
        foreach (['GET', 'POST', 'PUT', 'DELETE'] as $method) {
            $this->addRoute($method, $route, $handler);
        }
        return $this;
    }

    private function addRoute(string $method, string $route, callable $handler): void
    {
        $this->routes[] = [
            'method'  => $method,
            'route'   => $route,
            'handler' => $handler,
        ];
    }

    public function dispatch(Request $request): Response
    {
        $method = $request->getMethod();
        $route  = $request->getRoute();

        foreach ($this->routes as $entry) {
            if ($entry['method'] === $method && $entry['route'] === $route) {
                try {
                    $result = ($entry['handler'])($request);

                    if ($result instanceof Response) {
                        return $result;
                    }

                    return new JsonResponse($result);
                } catch (\Throwable $e) {
                    error_log("Router error: {$e->getMessage()}");
                    return JsonResponse::serverError();
                }
            }
        }

        return JsonResponse::notFound("Route '{$route}' not found");
    }

    public function getRoutes(): array
    {
        return $this->routes;
    }
}
