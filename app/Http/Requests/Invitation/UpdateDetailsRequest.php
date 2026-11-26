<?php

namespace App\Http\Requests\Invitation;

use Carbon\CarbonImmutable;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Wedding date/time and invitation wording.
 * Date and time come from separate mobile-friendly inputs and are combined
 * into `wedding_at` in the invitation's timezone (Asia/Kolkata by default).
 */
class UpdateDetailsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'wedding_date' => ['nullable', 'date_format:Y-m-d', 'after:2000-01-01', 'before:2100-01-01', 'required_with:wedding_time'],
            'wedding_time' => ['nullable', 'date_format:H:i'],
            'headline_mr' => ['nullable', 'string', 'max:150'],
            'tagline_mr' => ['nullable', 'string', 'max:255'],
            'message_mr' => ['nullable', 'string', 'max:3000'],
            'message_en' => ['nullable', 'string', 'max:3000'],
            'shloka_mr' => ['nullable', 'string', 'max:2000'],
            'closing_names_mr' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function invitationData(string $timezone): array
    {
        $data = $this->safe()->except(['wedding_date', 'wedding_time']);

        $date = $this->validated('wedding_date');
        $data['wedding_at'] = $date
            ? CarbonImmutable::createFromFormat('Y-m-d H:i', $date.' '.($this->validated('wedding_time') ?: '00:00'), $timezone)
                ->setTimezone(config('app.timezone'))
            : null;

        return $data;
    }
}
