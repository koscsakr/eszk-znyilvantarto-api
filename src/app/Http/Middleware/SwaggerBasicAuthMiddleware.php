<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SwaggerBasicAuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $authUser = config('services.swagger.user');
        $authPass = config('services.swagger.password');

        if ($request->getUser() !== $authUser || $request->getPassword() !== $authPass) {
            return response('Jogosulatlan hozzáférés (Swagger UI Basic Auth).', 401, [
                'WWW-Authenticate' => 'Basic realm="Swagger API Documentation"'
            ]);
        }

        return $next($request);
    }
}
