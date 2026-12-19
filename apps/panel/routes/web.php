<?php

declare(strict_types=1);

use Apps\Panel\Http\Controllers\DashboardController;
use Heritage\Support\Facades\Route;
use Ugarit\Artifacts\Teams\Http\Middleware\EnsureTeamMembership;

// Team-scoped authenticated dashboard route.
Route::prefix('{current_team}')
    ->middleware(['auth', 'verified', EnsureTeamMembership::class])
    ->group(function () {
        Route::get('dashboard', DashboardController::class)->name('dashboard');
    });

// Panel user settings routes (profile, security, appearance).
require __DIR__.'/settings.php';
