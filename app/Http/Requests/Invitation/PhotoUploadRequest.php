<?php

namespace App\Http\Requests\Invitation;

use App\Rules\UploadRules;
use Illuminate\Foundation\Http\FormRequest;

class PhotoUploadRequest extends FormRequest
{
    public function rules(): array
    {
        return ['photo' => UploadRules::image()];
    }
}
