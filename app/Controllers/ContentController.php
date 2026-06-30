<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\JsonResponse;

class ContentController
{
    private string $dataPath;

    public function __construct()
    {
        $this->dataPath = dirname(__DIR__, 2) . '/data/';
    }

    public function getLessons(): JsonResponse
    {
        return $this->readJsonFile('lessons.json');
    }

    public function getGlossary(): JsonResponse
    {
        return $this->readJsonFile('glossary.json');
    }

    private function readJsonFile(string $filename): JsonResponse
    {
        $path = $this->dataPath . $filename;

        if (!file_exists($path)) {
            error_log("ContentController: Archivo no encontrado - {$path}");
            return JsonResponse::notFound("Archivo de datos '{$filename}' no encontrado");
        }

        $raw = file_get_contents($path);

        if ($raw === false) {
            error_log("ContentController: Error al leer - {$path}");
            return JsonResponse::serverError("Error al leer el archivo de datos");
        }

        $data = json_decode($raw, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log("ContentController: JSON inválido - " . json_last_error_msg());
            return JsonResponse::serverError("Error al procesar los datos");
        }

        return new JsonResponse(['status' => 'ok', 'data' => $data], 200);
    }
}
