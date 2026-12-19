<?php

declare(strict_types=1);

namespace Apps\Panel\Http\Controllers\Settings;

use Apps\Panel\Http\Controllers\Controller;
use Apps\Panel\Http\Requests\Settings\PasswordUpdateRequest;
use Apps\Panel\Http\Requests\Settings\TwoFactorAuthenticationRequest;
use Heritage\Http\RedirectResponse;
use Heritage\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;
use Ugarit\Fortify\Features;

/**
 * Class SecurityController
 *
 * Handles password updates, two-factor authentication management, and passkey
 * listing inside the panel settings surface (`apps/panel`).
 */
class SecurityController extends Controller
{
    /**
     * Show the user's security settings page.
     *
     * @param  \Apps\Panel\Http\Requests\Settings\TwoFactorAuthenticationRequest  $request
     * @return \Inertia\Response
     */
    public function edit(TwoFactorAuthenticationRequest $request): Response
    {
        $props = [
            /* @chisel-2fa */
            'canManageTwoFactor' => Features::canManageTwoFactorAuthentication(),
            /* @end-chisel-2fa */
            /* @chisel-passkeys */
            'canManagePasskeys' => Features::canManagePasskeys(),
            'passkeys' => Features::canManagePasskeys()
                ? $request->user()
                    ->passkeys()
                    ->select(['id', 'name', 'credential', 'created_at', 'last_used_at'])
                    ->latest()
                    ->get()
                    ->map(fn ($passkey) => [
                        'id' => $passkey->id,
                        'name' => $passkey->name,
                        'authenticator' => $passkey->authenticator,
                        'created_at_diff' => $passkey->created_at->diffForHumans(),
                        'last_used_at_diff' => $passkey->last_used_at?->diffForHumans(),
                    ])
                    ->values()
                    ->all()
                : [],
            /* @end-chisel-passkeys */
            'passwordRules' => Password::defaults()->toPasswordRulesString(),
        ];

        /* @chisel-2fa */
        if (Features::canManageTwoFactorAuthentication()) {
            $request->ensureStateIsValid();

            $props['twoFactorEnabled'] = $request->user()->hasEnabledTwoFactorAuthentication();
            $props['requiresConfirmation'] = Features::optionEnabled(Features::twoFactorAuthentication(), 'confirm');
        }
        /* @end-chisel-2fa */

        return Inertia::render('panel/settings/Security', $props);
    }

    /**
     * Update the authenticated user's password.
     *
     * @param  \Apps\Panel\Http\Requests\Settings\PasswordUpdateRequest  $request
     * @return \Heritage\Http\RedirectResponse
     */
    public function update(PasswordUpdateRequest $request): RedirectResponse
    {
        $request->user()->update([
            'password' => $request->password,
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Password updated.')]);

        return back();
    }
}
