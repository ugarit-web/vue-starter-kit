<?php

declare(strict_types=1);

namespace Apps\Auth\Actions\Fortify;

use Apps\Auth\Concerns\PasswordValidationRules;
use Apps\Auth\Models\User;
use Heritage\Support\Facades\Validator;
use Ugarit\Fortify\Contracts\ResetsUserPasswords;

/**
 * Class ResetUserPassword
 *
 * Fortify password reset action validating and updating the user's password.
 */
class ResetUserPassword implements ResetsUserPasswords
{
    use PasswordValidationRules;

    /**
     * Validate and reset the user's forgotten password.
     *
     * @param  \Apps\Auth\Models\User  $user
     * @param  array<string, string>  $input
     * @return void
     */
    public function reset(User $user, array $input): void
    {
        Validator::make($input, [
            'password' => $this->passwordRules(),
        ])->validate();

        $user->forceFill([
            'password' => $input['password'],
        ])->save();
    }
}
