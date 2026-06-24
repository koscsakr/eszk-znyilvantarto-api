<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\ApiLog;
use JsonException;
use Symfony\Component\HttpFoundation\Response;

class ApiLoggingMiddleware
{
    /**
     * @throws JsonException
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->is('api/*')) {
            ApiLog::create([
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'ip_address' => $request->ip() ?? '127.0.0.1',
                'request_payload' => json_encode($request->all(), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'response_payload' => $response->getContent() ?: null,
                'status_code' => $response->getStatusCode(),
            ]);
        }

        return $response;
    }
}
