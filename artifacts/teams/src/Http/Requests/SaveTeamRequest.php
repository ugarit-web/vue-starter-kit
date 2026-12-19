<?php

namespace Ugarit\Artifacts\Teams\Http\Requests;

use Ugarit\Artifacts\Teams\Rules\TeamName;
use Heritage\Contracts\Validation\ValidationRule;
use Heritage\Foundation\Http\FormRequest;

class SaveTeamRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', new TeamName],
        ];
    }
}
