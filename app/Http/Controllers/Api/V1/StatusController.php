<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class StatusController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'data' => [
                'name' => config('app.name'),
                'version' => config('api.version'),
                'environment' => app()->environment(),
                'support_email' => config('api.support_email'),
                'status' => 'online',
                'timestamp' => now()->toISOString(),
            ],
        ]);
    }
}
