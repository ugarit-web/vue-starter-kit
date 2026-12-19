<?php

declare(strict_types=1);

namespace Apps\Auth\Actions\Fortify;

use Apps\Auth\Concerns\PasswordValidationRules;
use Apps\Auth\Concerns\ProfileValidationRules;
use Apps\Auth\Models\User;
use Heritage\Support\Facades\DB;
use Heritage\Support\Facades\Validator;
use Ugarit\Artifacts\Teams\Actions\CreateTeam;
use Ugarit\Fortify\Contracts\CreatesNewUsers;

/**
 * Class CreateNewUser
 *
 * Fortify registration action validating input, creating the new user account,
 * and provisioning their personal team inside a single atomic transaction.
 */
class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Create a new action instance.
     *
     * @param  \Ugarit\Artifacts\Teams\Actions\CreateTeam  $createTeam
     */
    public function __construct(private CreateTeam $createTeam)
    {
        //
    }

    /**
     * Validate and create a newly registered user with a personal team.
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

        return DB::transaction(function () use ($input) {
            $user = User::create([
                'name' => $input['name'],
                'email' => $input['email'],
                'password' => $input['password'],
            ]);

            $this->createTeam->handle($user, $user->name."'s Team", isPersonal: true);

            return $user;
        });
    }
}
