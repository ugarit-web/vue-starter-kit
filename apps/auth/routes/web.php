<?php

declare(strict_types=1);

use Heritage\Support\Facades\Route;

/* @chisel-passkeys */
// Well-known passkey discovery endpoint for WebAuthn clients and password managers.
Route::get('.well-known/passkey-endpoints', function () {
    return response()->json([
        'enroll' => route('security.edit'),
        'manage' => route('security.edit'),
    ]);
})->name('well-known.passkeys');
/* @end-chisel-passkeys */
