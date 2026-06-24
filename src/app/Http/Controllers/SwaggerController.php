<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Response;

class SwaggerController extends Controller
{
    /**
     * Display the Swagger UI documentation.
     *
     * @return View
     */
    public function index(): View
    {
        return view('swagger');
    }

    /**
     * Serve the generated Swagger JSON file.
     *
     * @return JsonResponse|\Illuminate\Http\Response
     */
    public function json(): JsonResponse|\Illuminate\Http\Response
    {
        $path = storage_path('api-docs/api-docs.json');

        if (!file_exists($path)) {
            return Response::json(['error' => 'A dokumentációs fájl nem található. Futtasd: php artisan l5-swagger:generate'], 404);
        }

        $content = file_get_contents($path);

        return Response::make($content, 200, [
            'Content-Type' => 'application/json'
        ]);
    }
}
