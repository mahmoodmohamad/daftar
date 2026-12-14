<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ResourceController;
use App\Support\ApiResources;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'store'])->name('api.login');

Route::middleware('auth:sanctum')->group(function (): void {
    Route::get('me', [AuthController::class, 'show'])->name('api.me');
    Route::post('logout', [AuthController::class, 'destroy'])->name('api.logout');

    foreach (ApiResources::names() as $resource) {
        Route::get($resource, [ResourceController::class, 'index'])
            ->defaults('resource', $resource)->name("api.$resource.index");
        Route::post($resource, [ResourceController::class, 'store'])
            ->defaults('resource', $resource)->name("api.$resource.store");
        Route::get("$resource/{record}", [ResourceController::class, 'show'])
            ->defaults('resource', $resource)->name("api.$resource.show");
        Route::match(['put', 'patch'], "$resource/{record}", [ResourceController::class, 'update'])
            ->defaults('resource', $resource)->name("api.$resource.update");
        Route::delete("$resource/{record}", [ResourceController::class, 'destroy'])
            ->defaults('resource', $resource)->name("api.$resource.destroy");
    }
});
