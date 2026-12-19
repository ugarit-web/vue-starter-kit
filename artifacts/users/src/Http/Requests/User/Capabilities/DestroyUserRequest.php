<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Users\Http\Requests\User\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Users\Capabilities\User\DestroyUserCapability;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Validates the deletion of a user, confirmed by typing their email address.
 */
#[ForAction(DestroyUserCapability::class)]
class DestroyUserRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload: the typed confirmation must
     * match the email address of the user being deleted, and `force` deletes permanently.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $user = $this->route('user');

        return [
            'confirmation' => [
                'required',
                'string',
                Rule::in($user instanceof User ? [(string) $user->email] : []),
            ],
            'force' => 'sometimes|boolean',
        ];
    }
}
