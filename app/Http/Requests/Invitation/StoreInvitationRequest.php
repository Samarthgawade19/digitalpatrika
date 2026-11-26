<?php

namespace App\Http\Requests\Invitation;

use App\Models\Invitation;
use App\Models\Template;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInvitationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Invitation::class);
    }

    public function rules(): array
    {
        return [
            'template_id' => ['required', 'integer', Rule::exists('templates', 'id')->where('is_active', true)->whereNull('deleted_at')],
            'bride_name_mr' => ['required', 'string', 'max:150'],
            'groom_name_mr' => ['required', 'string', 'max:150'],
            'bride_name' => ['nullable', 'string', 'max:100', 'regex:/^[\pL\s.\'-]+$/u'],
            'groom_name' => ['nullable', 'string', 'max:100', 'regex:/^[\pL\s.\'-]+$/u'],
        ];
    }

    public function template(): Template
    {
        return Template::findOrFail($this->integer('template_id'));
    }

    /** Only content fields reach the model. */
    public function invitationData(): array
    {
        return $this->safe()->only(['bride_name_mr', 'groom_name_mr', 'bride_name', 'groom_name']);
    }
}
