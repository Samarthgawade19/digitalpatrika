<?php

namespace App\Http\Requests\Invitation;

use Illuminate\Foundation\Http\FormRequest;

/** Authorization is enforced on the route (`can:update,invitation`). */
class UpdateCoupleRequest extends FormRequest
{
    public function rules(): array
    {
        $latinName = ['nullable', 'string', 'max:100', 'regex:/^[\pL\s.\'-]+$/u'];

        return [
            'bride_name_mr' => ['required', 'string', 'max:150'],
            'groom_name_mr' => ['required', 'string', 'max:150'],
            'bride_name' => $latinName,
            'groom_name' => $latinName,
            'bride_title_mr' => ['nullable', 'string', 'max:50'],
            'groom_title_mr' => ['nullable', 'string', 'max:50'],
            'bride_about_mr' => ['nullable', 'string', 'max:255'],
            'groom_about_mr' => ['nullable', 'string', 'max:255'],
            'introduction_mr' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
