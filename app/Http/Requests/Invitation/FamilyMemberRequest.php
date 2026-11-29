<?php

namespace App\Http\Requests\Invitation;

use App\Enums\FamilySide;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FamilyMemberRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'side' => ['required', Rule::enum(FamilySide::class)],
            'relation_mr' => ['nullable', 'string', 'max:100'],
            'names_mr' => ['required', 'string', 'max:500'],
            'note_mr' => ['nullable', 'string', 'max:255'],
        ];
    }
}
