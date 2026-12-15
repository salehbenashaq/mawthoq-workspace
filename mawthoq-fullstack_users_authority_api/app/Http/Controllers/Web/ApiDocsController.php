<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use JsonException;

/**
 * Serves the interactive OpenAPI reference. The JSON document is kept in the
 * repository so it can be reviewed and diffed alongside the API routes.
 */
final class ApiDocsController extends Controller
{
    public function index(): View
    {
        return view('docs.api');
    }

    /**
     * @throws JsonException
     */
    public function spec(): JsonResponse
    {
        $path = resource_path('openapi/mawthoq.json');

        abort_unless(is_file($path), 500, 'OpenAPI document is missing.');

        $contents = file_get_contents($path);

        abort_if($contents === false, 500, 'OpenAPI document could not be read.');

        return response()
            ->json(json_decode($contents, true, 512, JSON_THROW_ON_ERROR))
            ->header('Cache-Control', 'public, max-age=300');
    }
}
