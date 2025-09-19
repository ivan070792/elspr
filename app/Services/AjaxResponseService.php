<?php

namespace App\Services;

use Illuminate\Http\JsonResponse;

class AjaxResponseService
{
    public function success(array $data = [], ?string $message = null): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $data,
            'message' => $message
        ]);
    }

    public function error(array $data = [], ?string $message = null, int $statusCode = 400): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'data' => $data,
            'message' => $message
        ], $statusCode);
    }

    public function notFound(?string $message = 'Ресурс не найден'): JsonResponse
    {
        return $this->error([], $message, 404);
    }

    public function badRequest(?string $message = 'Некорректный запрос'): JsonResponse
    {
        return $this->error([], $message, 400);
    }

    public function internalError(?string $message = 'Внутренняя ошибка сервера'): JsonResponse
    {
        return $this->error([], $message, 500);
    }
}
