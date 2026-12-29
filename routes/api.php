<?php

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('meta', fn (): JsonResponse => response()->json([
        'name' => config('shagalni.name'),
        'tagline' => config('shagalni.tagline'),
        'currency' => config('shagalni.currency'),
        'api_ready' => true,
    ]));

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::get('me', fn (Request $request): JsonResponse => response()->json([
            'id' => $request->user()?->id,
            'name' => $request->user()?->name,
            'role' => $request->user()?->role->value,
        ]));
    });
});
