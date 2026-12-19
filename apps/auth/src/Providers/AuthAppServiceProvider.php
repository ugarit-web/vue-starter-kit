<?php

declare(strict_types=1);

namespace Apps\Auth\Providers;

/* @chisel-registration */
use Apps\Auth\Actions\Fortify\CreateNewUser;
/* @end-chisel-registration */
use Apps\Auth\Actions\Fortify\ResetUserPassword;
use Heritage\Cache\RateLimiting\Limit;
use Heritage\Http\Request;
use Heritage\Support\Facades\RateLimiter;
use Heritage\Support\ServiceProvider;
use Heritage\Support\Str;
use Heritage\Validation\Rules\Password;
use Inertia\Inertia;
use Ugarit\Fortify\Features;
use Ugarit\Fortify\Fortify;

/**
 * Class AuthAppServiceProvider
 *
 * Service provider for the authentication delivery surface (`apps/auth`).
 * Binds Fortify actions, Inertia authentication views, and login/2FA/passkey rate limiters.
 */
class AuthAppServiceProvider extends ServiceProvider
{
    /**
     * Register any authentication surface services.
     *
     * @return void
     */
    public function register(): void
    {
        // Auth surface bindings
    }

    /**
     * Bootstrap Fortify actions, Inertia views, and rate limiters.
     *
     * @return void
     */
    public function boot(): void
    {
        $this->configureActions();
        $this->configureViews();
        $this->configureRateLimiting();
    }

    /**
     * Configure Fortify authentication actions.
     *
     * @return void
     */
    private function configureActions(): void
    {
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        /* @chisel-registration */
        Fortify::createUsersUsing(CreateNewUser::class);
        /* @end-chisel-registration */
    }

    /**
     * Configure Inertia authentication page renderers.
     *
     * @return void
     */
    private function configureViews(): void
    {
        Fortify::loginView(fn (Request $request) => Inertia::render('auth/Login', [
            'canResetPassword' => Features::enabled(Features::resetPasswords()),
            'status' => $request->session()->get('status'),
        ]));

        Fortify::resetPasswordView(fn (Request $request) => Inertia::render('auth/ResetPassword', [
            'email' => $request->email,
            'token' => $request->route('token'),
            'passwordRules' => Password::defaults()->toPasswordRulesString(),
        ]));

        Fortify::requestPasswordResetLinkView(fn (Request $request) => Inertia::render('auth/ForgotPassword', [
            'status' => $request->session()->get('status'),
        ]));

        /* @chisel-email-verification */
        Fortify::verifyEmailView(fn (Request $request) => Inertia::render('auth/VerifyEmail', [
            'status' => $request->session()->get('status'),
        ]));
        /* @end-chisel-email-verification */

        /* @chisel-registration */
        Fortify::registerView(fn () => Inertia::render('auth/Register', [
            'passwordRules' => Password::defaults()->toPasswordRulesString(),
        ]));
        /* @end-chisel-registration */

        /* @chisel-2fa */
        Fortify::twoFactorChallengeView(fn () => Inertia::render('auth/TwoFactorChallenge'));
        /* @end-chisel-2fa */

        /* @chisel-password-confirmation */
        Fortify::confirmPasswordView(fn () => Inertia::render('auth/ConfirmPassword'));
        /* @end-chisel-password-confirmation */
    }

    /**
     * Configure rate limiting for login, two-factor challenge, and passkey verification.
     *
     * @return void
     */
    private function configureRateLimiting(): void
    {
        /* @chisel-2fa */
        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });
        /* @end-chisel-2fa */

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        /* @chisel-passkeys */
        RateLimiter::for('passkeys', function (Request $request) {
            return Limit::perMinute(10)->by(
                ($request->input('credential.id') ?: $request->session()->getId()).'|'.$request->ip(),
            );
        });
        /* @end-chisel-passkeys */
    }
}
