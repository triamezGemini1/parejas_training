<?php

declare(strict_types=1);

namespace App\Core;

class Request
{
    private string $method;
    private string $uri;
    private string $route;
    private array $queryParams;
    private array $bodyParams;
    private array $headers;

    public function __construct()
    {
        $this->method       = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $this->uri          = $_SERVER['REQUEST_URI'] ?? '/';
        $this->queryParams  = $_GET;
        $this->bodyParams   = $this->parseBody();
        $this->headers      = $this->parseHeaders();
        $this->route        = $this->queryParams['route'] ?? '';
        unset($this->queryParams['route']);
    }

    private function parseBody(): array
    {
        if ($this->method === 'GET') {
            return [];
        }

        $contentType = $_SERVER['CONTENT_TYPE'] ?? $_SERVER['HTTP_CONTENT_TYPE'] ?? '';

        if (str_contains($contentType, 'application/json')) {
            $raw = file_get_contents('php://input');
            $decoded = json_decode($raw, true);
            return is_array($decoded) ? $decoded : [];
        }

        if (str_contains($contentType, 'application/x-www-form-urlencoded')) {
            return $_POST;
        }

        $raw = file_get_contents('php://input');
        if ($raw !== false && $raw !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return [];
    }

    private function parseHeaders(): array
    {
        $headers = [];
        foreach ($_SERVER as $key => $value) {
            if (str_starts_with($key, 'HTTP_')) {
                $name = str_replace(' ', '-', ucwords(
                    strtolower(str_replace('_', ' ', substr($key, 5)))
                ));
                $headers[$name] = $value;
            }
        }
        return $headers;
    }

    public function getMethod(): string
    {
        return $this->method;
    }

    public function getUri(): string
    {
        return $this->uri;
    }

    public function getRoute(): string
    {
        return $this->route;
    }

    public function getQueryParams(): array
    {
        return $this->queryParams;
    }

    public function getBodyParams(): array
    {
        return $this->bodyParams;
    }

    public function getHeaders(): array
    {
        return $this->headers;
    }

    public function getHeader(string $name): ?string
    {
        $normalized = str_replace('-', '_', strtoupper($name));
        foreach ($this->headers as $key => $value) {
            if (str_replace('-', '_', strtoupper($key)) === $normalized) {
                return $value;
            }
        }
        return null;
    }

    public function input(string $key, $default = null)
    {
        if (isset($this->bodyParams[$key])) {
            return $this->bodyParams[$key];
        }
        if (isset($this->queryParams[$key])) {
            return $this->queryParams[$key];
        }
        return $default;
    }

    public function isMethod(string $method): bool
    {
        return $this->method === strtoupper($method);
    }

    public static function capture(): self
    {
        return new self();
    }
}
