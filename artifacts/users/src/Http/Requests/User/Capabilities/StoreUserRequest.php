<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Users\Http\Requests\User\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Users\Capabilities\User\SaveUserCapability;

/**
 * Validates incoming payload for creating a new User record.
 */
#[ForAction(SaveUserCapability::class)]
class StoreUserRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming creation payload.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
        ];
    }
}
