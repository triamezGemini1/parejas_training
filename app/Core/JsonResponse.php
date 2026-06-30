<?php

declare(strict_types=1);

namespace App\Core;

class JsonResponse extends Response
{
    public function __construct(mixed $data, int $statusCode = 200)
    {
        $body = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        parent::__construct($statusCode, $body, [
            'Content-Type'   => 'application/json; charset=utf-8',
            'Cache-Control'  => 'no-cache, no-store, must-revalidate',
        ]);
    }

    public static function ok(mixed $data = null): self
    {
        return new self(['status' => 'ok', 'data' => $data], 200);
    }

    public static function created(mixed $data = null): self
    {
        return new self(['status' => 'created', 'data' => $data], 201);
    }

    public static function badRequest(string $message = 'Bad Request'): self
    {
        return new self(['status' => 'error', 'message' => $message], 400);
    }

    public static function notFound(string $message = 'Not Found'): self
    {
        return new self(['status' => 'error', 'message' => $message], 404);
    }

    public static function serverError(string $message = 'Internal Server Error'): self
    {
        return new self(['status' => 'error', 'message' => $message], 500);
    }
}
