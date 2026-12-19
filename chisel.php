<?php

require getenv('UGARIT_INSTALLER_AUTOLOADER') ?: __DIR__.'/vendor/autoload.php';

use Ugarit\Chisel\Chisel;
use Ugarit\Chisel\Question;
use Ugarit\Prompts\Support\Logger;
use Symfony\Component\Process\Process;

use function Ugarit\Prompts\task;

function chiselRun(array $command, string $label, bool $ignoreFailure = false): void
{
    $process = task(
        label: $label,
        keepSummary: true,
        callback: function (Logger $logger) use ($command, $ignoreFailure) {
            $process = new Process($command);
            $process->run(function ($type, $line) use ($logger) {
                $logger->line($line);
            });

            if ($process->isSuccessful()) {
                $logger->success(implode(' ', $command));

                return $process;
            }

            if ($ignoreFailure) {
                $logger->warning(implode(' ', $command).' (completed with warnings/skipped)');

                return $process;
            }

            $logger->error(implode(' ', $command));
            $logger->error('Error output: '.trim($process->getErrorOutput()));
            $logger->error('Chisel: Your project may be in a partially-modified state — review the output above before continuing.');

            return $process;
        },
    );

    if (! $process->isSuccessful() && ! $ignoreFailure) {
        exit($process->getExitCode());
    }
}

function chiselSkipsNode(): bool
{
    return filter_var(
        $_ENV['UGARIT_INSTALLER_NO_NODE']
            ?? $_SERVER['UGARIT_INSTALLER_NO_NODE']
            ?? getenv('UGARIT_INSTALLER_NO_NODE'),
        FILTER_VALIDATE_BOOL,
    );
}

function chiselRemoveNpmPackages(Chisel $c, string ...$packages): void
{
    if (! chiselSkipsNode()) {
        $c->npm()->remove(...$packages);

        return;
    }

    foreach ($packages as $package) {
        $c->file('package.json')->removeLinesContaining('"'.$package.'":');
    }
}

/**
 * Framework-specific filenames are supplied by the sibling chisel-paths.php
 * that ships with each Inertia kit (React/Svelte/Vue). After build both files
 * land in the project root.
 *
 * @var array{
 *     login: string,
 *     register: string,
 *     welcome: string,
 *     profile: string,
 *     security: string,
 *     verify_email: string,
 *     two_factor_challenge: string,
 *     confirm_password: string,
 *     auth_types: string,
 *     two_factor_files: list<string>,
 *     two_factor_otp_package: ?string,
 *     passkey_files: list<string>,
 *  } $paths
 */
$paths = require __DIR__.'/chisel-paths.php';

return Chisel::script(__DIR__)
    ->questions([
        Question::multiselect(
            name: 'auth_features',
            label: 'Which authentication features would you like to enable?',
            options: [
                'email-verification' => 'Email verification',
                'registration' => 'Registration',
                '2fa' => 'Two-factor authentication',
                'passkeys' => 'Passkeys',
                'password-confirmation' => 'Password confirmation',
            ],
            default: ['email-verification', 'registration', '2fa', 'passkeys', 'password-confirmation'],
            hint: 'Use space to select, enter to confirm.',
        ),
    ])
    ->selected(
        'auth_features',
        'registration',
        then: function (Chisel $c) use ($paths) {
            $c->files(
                'config/fortify.php',
                'apps/auth/src/Providers/AuthAppServiceProvider.php',
                $paths['login'],
                $paths['welcome'],
            )->removeSectionMarkers('registration');
        },
        else: function (Chisel $c) use ($paths) {
            $c->file('config/fortify.php')->removeSection('registration');

            $c->files(
                'apps/auth/src/Providers/AuthAppServiceProvider.php',
                $paths['login'],
                $paths['welcome'],
            )->removeSection('registration');

            $c->files(
                'apps/auth/src/Actions/Fortify/CreateNewUser.php',
                'apps/auth/src/Http/Responses/RegisterResponse.php',
                $paths['register'],
                'tests/Feature/Auth/RegistrationTest.php',
            )->delete();
        },
    )
    ->selected(
        'auth_features',
        'email-verification',
        then: function (Chisel $c) use ($paths) {
            $c->files(
                'config/fortify.php',
                $paths['profile'],
                'apps/auth/src/Providers/AuthAppServiceProvider.php',
            )->removeSectionMarkers('email-verification');
        },
        else: function (Chisel $c) use ($paths) {
            $c->php('apps/auth/src/Models/User.php')
                ->removeImport('Heritage\Contracts\Auth\MustVerifyEmail')
                ->removeInterface('MustVerifyEmail');

            $c->files(
                'config/fortify.php',
                'apps/auth/src/Providers/AuthAppServiceProvider.php',
                $paths['profile'],
            )->removeSection('email-verification');

            $c->files(
                'apps/auth/src/Http/Responses/VerifyEmailResponse.php',
                $paths['verify_email'],
                'tests/Feature/Auth/EmailVerificationTest.php',
                'tests/Feature/Auth/VerificationNotificationTest.php',
            )->delete();
        },
    )
    ->selected(
        'auth_features',
        '2fa',
        then: function (Chisel $c) use ($paths) {
            $c->files(
                'apps/auth/src/Models/User.php',
                'artifacts/authentication/database/factories/UserFactory.php',
                $paths['security'],
                $paths['auth_types'],
                'config/fortify.php',
                'apps/auth/src/Providers/AuthAppServiceProvider.php',
                'apps/panel/src/Http/Controllers/Settings/SecurityController.php',
            )->removeSectionMarkers('2fa');
        },
        else: function (Chisel $c) use ($paths) {
            $c->php('apps/auth/src/Models/User.php')
                ->removeImport('Ugarit\Fortify\TwoFactorAuthenticatable')
                ->removeTrait('TwoFactorAuthenticatable');

            $c->files(
                'apps/auth/src/Models/User.php',
                'artifacts/authentication/database/factories/UserFactory.php',
                'config/fortify.php',
                'apps/auth/src/Providers/AuthAppServiceProvider.php',
                'apps/panel/src/Http/Controllers/Settings/SecurityController.php',
                $paths['security'],
                $paths['auth_types'],
            )->removeSection('2fa');

            if ($paths['two_factor_otp_package'] !== null) {
                chiselRemoveNpmPackages($c, $paths['two_factor_otp_package']);
            }

            $c->files(...[
                $paths['two_factor_challenge'],
                ...$paths['two_factor_files'],
                'artifacts/authentication/database/migrations/2026_11_05_194100_add_two_factor_columns_to_users_table.php',
                'tests/Feature/Auth/TwoFactorChallengeTest.php',
            ])->delete();
        },
    )
    ->selected(
        'auth_features',
        'passkeys',
        then: function (Chisel $c) use ($paths) {
            $c->files(
                'config/fortify.php',
                'apps/auth/src/Providers/AuthAppServiceProvider.php',
                'apps/panel/src/Http/Controllers/Settings/SecurityController.php',
                'apps/panel/routes/settings.php',
                'tests/Feature/Auth/AuthenticationTest.php',
                'tests/Feature/Settings/SecurityTest.php',
                $paths['auth_types'],
                $paths['security'],
                $paths['login'],
                $paths['confirm_password'],
            )->removeSectionMarkers('passkeys');
        },
        else: function (Chisel $c) use ($paths) {
            $c->php('apps/auth/src/Models/User.php')
                ->removeImport('Ugarit\Fortify\PasskeyAuthenticatable')
                ->removeImport('Ugarit\Fortify\Contracts\PasskeyUser')
                ->removeTrait('PasskeyAuthenticatable')
                ->removeInterface('PasskeyUser');

            $c->files(
                'config/fortify.php',
                'apps/auth/src/Providers/AuthAppServiceProvider.php',
                'apps/panel/src/Http/Controllers/Settings/SecurityController.php',
                'apps/panel/routes/settings.php',
                'tests/Feature/Auth/AuthenticationTest.php',
                'tests/Feature/Settings/SecurityTest.php',
                $paths['auth_types'],
                $paths['security'],
                $paths['login'],
                $paths['confirm_password'],
            )->removeSection('passkeys');

            chiselRemoveNpmPackages($c, '@ugarit/passkeys');

            $c->files(...[
                ...$paths['passkey_files'],
                'apps/auth/src/Http/Responses/PasskeyLoginResponse.php',
                'artifacts/authentication/database/migrations/2026_11_05_194000_create_passkeys_table.php',
            ])->delete();
        },
    )
    ->selectedAny(
        'auth_features',
        ['2fa', 'passkeys'],
        then: function (Chisel $c) use ($paths) {
            $c->file($paths['security'])
                ->removeSectionMarkers('2fa-or-passkeys');
        },
        else: function (Chisel $c) use ($paths) {
            $c->file($paths['security'])
                ->removeSection('2fa-or-passkeys');
        },
    )
    ->selected(
        'auth_features',
        'password-confirmation',
        then: function (Chisel $c) {
            $c->files(
                'apps/auth/src/Providers/AuthAppServiceProvider.php',
                'apps/panel/routes/settings.php',
                'tests/Feature/Settings/SecurityTest.php',
            )->removeSectionMarkers('password-confirmation');
        },
        else: function (Chisel $c) use ($paths) {
            $c->file('config/fortify.php')
                ->replace("'confirmPassword' => true,", "'confirmPassword' => false,");

            $c->files(
                'apps/auth/src/Providers/AuthAppServiceProvider.php',
                'apps/panel/routes/settings.php',
                'tests/Feature/Settings/SecurityTest.php',
            )->removeSection('password-confirmation');

            $c->files(
                $paths['confirm_password'],
                'tests/Feature/Auth/PasswordConfirmationTest.php',
            )->delete();
        },
    )
    ->apply(function (Chisel $c): void {
        $c->file('composer.json')
            ->removeLinesContaining('"@php scribe install:features --ansi"');

        chiselRun(['composer', 'lint'], 'Composer Lint', ignoreFailure: true);
        chiselRun(['php', 'scribe', 'wayfinder:generate', '--with-form', '--no-interaction'], 'Generate Wayfinder Resources');

        if (! chiselSkipsNode()) {
            $c->npm()->run('check:fix');
        }

        $c->files(
            'apps/panel/src/Console/Commands/InstallFeaturesCommand.php',
            'chisel.php',
            'chisel-paths.php',
        )->delete();
    });
