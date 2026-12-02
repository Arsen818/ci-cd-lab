<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use RuntimeException;

class HealthCheckController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json(['status' => 'OK'], 200);
    }

    public function debugSentry(): never
    {
        abort_unless(app()->isLocal(), 404);

        throw new RuntimeException('Тестовий виняток для перевірки інтеграції Sentry (ЛР № 9)');
    }
}
