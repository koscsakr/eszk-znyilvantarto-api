<?php

use App\Http\Middleware\ApiLoggingMiddleware;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->api(append: [
            ApiLoggingMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
		$exceptions->render(function (ModelNotFoundException $e) {
			return response()->json([
				'success' => false,
				'error' => 'A kért erőforrás nem található.',
				'code' => 404
			], 404);
		});

        $exceptions->render(function (NotFoundHttpException $e) {
            return response()->json([
                'success' => false,
                'error' => 'A kért erőforrás nem található.',
                'code' => 404
            ], 404);
        });

		$exceptions->render(function (ValidationException $e) {
			return response()->json([
				'success' => false,
				'message' => 'A megadott adatok érvénytelenek.',
				'errors' => $e->errors(),
				'code' => 422
			], 422);
		});

		$exceptions->render(function (Throwable $e) {
			if (config('app.debug')) {
				return null;
			}

			return response()->json([
				'success' => false,
				'error' => 'Belső szerverhiba történt.',
				'code' => 500
			], 500);
		});
	})->create();
