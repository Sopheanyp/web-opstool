<?php

use App\Http\Controllers\Tools\DnsLookupController;
use App\Http\Controllers\Tools\SecurityHeadersController;
use App\Http\Controllers\Tools\SslCheckerController;
use App\Http\Requests\SafeTargetRequest;
use App\Services\NetworkSafetyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Tool API Routes (Rate-limited: 60 requests per minute per IP)
|--------------------------------------------------------------------------
*/
Route::post('/ssl-checker', [SslCheckerController::class, 'check'])
    ->middleware('throttle:60,1')
    ->name('api.ssl-checker');

Route::post('/dns-lookup', [DnsLookupController::class, 'lookup'])
    ->middleware('throttle:60,1')
    ->name('api.dns-lookup');

Route::post('/security-headers', [SecurityHeadersController::class, 'scan'])
    ->middleware('throttle:60,1')
    ->name('api.security-headers');

Route::prefix('tools')
    ->middleware('throttle:60,1')
    ->name('api.tools.')
    ->group(function () {
        // Shared SSRF-safe target validation endpoint (verifies public target resolution)
        Route::post('/validate-target', function (SafeTargetRequest $request, NetworkSafetyService $safety): JsonResponse {
            $result = $safety->assertSafePublicTarget($request->validated('target'));

            return response()->json([
                'ok' => true,
                'host' => $result['host'],
                'ips' => $result['ips'],
            ]);
        })->name('validate-target');

        // Tool #1 (SSL Checker), Tool #2 (DNS Lookup), and Tool #3 (Security Headers)
        // endpoints will be registered inside this throttled group.
    });
