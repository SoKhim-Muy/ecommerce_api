<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\ApiRequest;

class LogApiRequests
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        ApiRequest::create([
            'method'  => $request->method(),
            'uri'     => $request->path(),
            'status'  => $response->getStatusCode(),
            'payload' => json_encode($request->except(['password', 'password_confirmation'])),
            'user_id' => $request->user()?->id,
        ]);

        return $response;
    }
}
