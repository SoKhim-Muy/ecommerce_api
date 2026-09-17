<?php

namespace App\Traits;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;

trait ApiResponse
{
    protected function success($data = [], string $message = 'Success', int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'meta' => [],
        ], $status);
    }

    protected function successWithPagination(LengthAwarePaginator $paginator, $data = [], string $message = 'Success', int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'count' => $paginator->count(),
            ],
        ], $status);
    }

    protected function successResponse($data = [], $message = 'Success', $meta = [], $status = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'meta' => $meta,
        ], $status);
    }

    protected function error($message = 'Something went wrong', $errors = [], $status = 400): JsonResponse
    {
        if (is_int($errors) || (is_string($errors) && ctype_digit($errors))) {
            $status = (int) $errors;
            $errors = [];
        }

        return $this->errorResponse($message, $errors, $status);
    }

    protected function errorResponse($message = 'Something went wrong', $errors = [], $status = 400): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], $status);
    }
}
