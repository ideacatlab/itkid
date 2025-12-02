<?php

use App\Http\Controllers\Api\Admin\AnalyticsController;
use App\Http\Controllers\Api\Tracking\VisitorPageViewController;
use App\Http\Controllers\Api\Tracking\VisitorSessionController;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

Route::middleware([
    'api',
    EncryptCookies::class,
    AddQueuedCookiesToResponse::class,
    StartSession::class,
    ShareErrorsFromSession::class,
])->group(function () {
    Route::post('/visitor/beat', [VisitorSessionController::class, 'beat'])
        ->name('api.visitor.beat');

    Route::post('/visitor/page-view', [VisitorPageViewController::class, 'store'])
        ->name('api.visitor.page-view');

});

Route::middleware([
    'web',
    \Filament\Http\Middleware\Authenticate::class,
])->prefix('admin/api')->group(function () {
    Route::get('/analytics/top-pages', [AnalyticsController::class, 'topPages'])
        ->name('admin.api.analytics.top-pages');
});
