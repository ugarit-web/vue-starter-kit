<?php

namespace Ugarit\Artifacts\Teams\Http\Requests;

use Ugarit\Artifacts\Teams\Enums\TeamRole;
use Ugarit\Artifacts\Teams\Models\Team;
use Ugarit\Artifacts\Teams\Rules\UniqueTeamInvitation;
use Heritage\Contracts\Validation\ValidationRule;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;

class CreateTeamInvitationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $team = $this->route('team');

        abort_if(! $team instanceof Team, 404);

        return [
            'email' => ['required', 'string', 'email', 'max:255', new UniqueTeamInvitation($team)],
            'role' => ['required', 'string', Rule::enum(TeamRole::class)],
        ];
    }
}
