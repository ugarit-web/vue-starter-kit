<?php

declare(strict_types=1);

use Heritage\Support\Facades\Route;

// Public landing page rendered via Inertia on the web surface.
Route::inertia('/', 'web/Welcome')->name('home');
