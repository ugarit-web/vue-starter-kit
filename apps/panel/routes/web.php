<?php

declare(strict_types=1);

use Heritage\Support\Facades\Route;

// Authenticated dashboard surface route.
Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'panel/Dashboard')->name('dashboard');
});

// Panel user settings routes (profile, security, appearance).
require __DIR__.'/settings.php';
