<?php

namespace App\Http\Requests\Invitation;

use App\Rules\ValidSlug;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSlugRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['slug' => strtolower(trim((string) $this->input('slug')))]);
    }

    public function rules(): array
    {
        return [
            'slug' => ['required', 'string', new ValidSlug($this->route('invitation')?->id)],
        ];
    }
}
