<?php

namespace Tests\Unit;

use App\Traits\ApiResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Tests\TestCase;

class ApiResponseTest extends TestCase
{
    public function test_trait_provides_success_and_pagination_response_helpers(): void
    {
        $controller = new class
        {
            use ApiResponse;

            public function callSuccess(array $data, string $message, int $status)
            {
                return $this->success($data, $message, $status);
            }

            public function callSuccessWithPagination($paginator, $data, string $message)
            {
                return $this->successWithPagination($paginator, $data, $message);
            }

            public function callError(string $message, $errorsOrStatus = [], $status = 400)
            {
                return $this->error($message, $errorsOrStatus, $status);
            }
        };

        $response = $controller->callSuccess(['id' => 1], 'OK', 201);

        $payload = json_decode($response->getContent(), true, 512, JSON_THROW_ON_ERROR);

        $this->assertSame(201, $response->getStatusCode());
        $this->assertTrue($payload['success']);
        $this->assertSame('OK', $payload['message']);

        $paginator = new LengthAwarePaginator(['item'], 1, 15, 1);
        $paginatedResponse = $controller->callSuccessWithPagination(
            $paginator,
            ['item'],
            'Items retrieved successfully'
        );

        $paginatedPayload = json_decode($paginatedResponse->getContent(), true, 512, JSON_THROW_ON_ERROR);

        $this->assertSame(200, $paginatedResponse->getStatusCode());
        $this->assertSame('Items retrieved successfully', $paginatedPayload['message']);
        $this->assertArrayHasKey('meta', $paginatedPayload);

        $errorResponse = $controller->callError('Something failed', 422);
        $errorPayload = json_decode($errorResponse->getContent(), true, 512, JSON_THROW_ON_ERROR);

        $this->assertSame(422, $errorResponse->getStatusCode());
        $this->assertFalse($errorPayload['success']);
        $this->assertSame('Something failed', $errorPayload['message']);
    }
}
