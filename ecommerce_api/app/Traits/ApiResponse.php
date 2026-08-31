<?php

namespace App\Traits;

trait ApiResponse
{
    protected function successResponse($data = [], $message = 'Success', $meta = [], $status = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'meta' => $meta,
        ], $status);
    }

    protected function errorResponse($message = 'Something went wrong', $errors = [], $status = 400)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], $status);
    }
}
