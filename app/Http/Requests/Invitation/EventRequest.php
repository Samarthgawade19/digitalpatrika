<?php

namespace App\Http\Requests\Invitation;

use App\Rules\HttpUrl;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EventRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title_mr' => ['required', 'string', 'max:150'],
            'title' => ['nullable', 'string', 'max:150'],
            'event_date' => ['nullable', 'date_format:Y-m-d', 'after:2000-01-01', 'before:2100-01-01'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i'],
            'date_text_mr' => ['nullable', 'string', 'max:255'],
            'venue_name' => ['nullable', 'string', 'max:200'],
            'address' => ['nullable', 'string', 'max:1000'],
            'map_url' => ['nullable', 'string', 'max:2048', new HttpUrl],
            'description_mr' => ['nullable', 'string', 'max:1000'],
            'icon' => ['nullable', 'string', Rule::in(config('nimantran.event_icons'))],
        ];
    }
}
