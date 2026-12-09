<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BaseApiController extends Controller
{
    /**
     * Escape karakter wildcard LIKE (%, _, \) dan batasi panjang query pencarian.
     */
    protected function escapeLike(string $value, int $maxLength = 100): string
    {
        $trimmed = mb_substr(trim($value), 0, $maxLength);

        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $trimmed);
    }

    /**
     * Batasi parameter pagination agar tidak dapat dimanipulasi dengan nilai ekstrem.
     */
    protected function boundedPerPage(Request $request, int $default = 15, int $max = 100): int
    {
        return max(1, min($max, $request->integer('per_page', $default)));
    }

    protected function successResponse(mixed $data = null, string $message = 'Berhasil', int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    protected function errorResponse(string $message, int $status = 400, mixed $errors = null): JsonResponse
    {
        $payload = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $status);
    }
}
