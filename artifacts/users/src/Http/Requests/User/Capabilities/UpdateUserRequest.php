<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Users\Http\Requests\User\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Users\Capabilities\User\SaveUserCapability;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Validates incoming payload for updating an existing User record.
 */
#[ForAction(SaveUserCapability::class)]
class UpdateUserRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming update payload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $user = $this->route('user');
        $userId = $user instanceof User ? $user->id : $user;

        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => [
                'sometimes',
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'password' => ['sometimes', 'nullable', 'string', 'min:8'],
        ];
    }
}
