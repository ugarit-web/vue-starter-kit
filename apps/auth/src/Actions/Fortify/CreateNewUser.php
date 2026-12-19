<?php

declare(strict_types=1);

namespace Apps\Auth\Actions\Fortify;

use Apps\Auth\Concerns\PasswordValidationRules;
use Apps\Auth\Concerns\ProfileValidationRules;
use Apps\Auth\Models\User;
use Heritage\Support\Facades\Validator;
use Ugarit\Fortify\Contracts\CreatesNewUsers;

/**
 * Class CreateNewUser
 *
 * Fortify registration action validating input and creating a new user account.
 */
class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     * @return \Apps\Auth\Models\User
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            ...$this->profileRules(),
            'password' => $this->passwordRules(),
        ])->validate();

        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => $input['password'],
        ]);
    }
}
