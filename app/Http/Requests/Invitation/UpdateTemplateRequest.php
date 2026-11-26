<?php

namespace App\Http\Requests\Invitation;

use App\Models\Template;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTemplateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'template_id' => ['required', 'integer', Rule::exists('templates', 'id')->where('is_active', true)->whereNull('deleted_at')],
        ];
    }

    public function template(): Template
    {
        return Template::findOrFail($this->integer('template_id'));
    }
}
