<?php

namespace App\Http\Requests\Invitation;

use App\Rules\UploadRules;
use Illuminate\Foundation\Http\FormRequest;

class GalleryUploadRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            // PHP's max_file_uploads is 20; the uploader sends files in small batches.
            'photos' => ['required', 'array', 'min:1', 'max:20'],
            'photos.*' => UploadRules::image(),
        ];
    }

    public function attributes(): array
    {
        return ['photos.*' => __('validation.attributes.photo')];
    }
}
