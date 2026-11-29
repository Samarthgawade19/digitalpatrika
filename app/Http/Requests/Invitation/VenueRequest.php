<?php

namespace App\Http\Requests\Invitation;

use App\Rules\HttpUrl;
use App\Support\MapCoordinates;
use Illuminate\Foundation\Http\FormRequest;

class VenueRequest extends FormRequest
{
    /** Fill latitude/longitude from a pasted Google Maps link when not given. */
    protected function prepareForValidation(): void
    {
        $url = trim((string) $this->input('google_maps_url'));
        $this->merge(['google_maps_url' => $url !== '' ? $url : null]);

        if (blank($this->input('latitude')) && blank($this->input('longitude')) && ($coords = MapCoordinates::fromUrl($url))) {
            $this->merge(['latitude' => $coords[0], 'longitude' => $coords[1]]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:200'],
            'name_mr' => ['nullable', 'string', 'max:200'],
            'address' => ['nullable', 'string', 'max:1000'],
            'address_mr' => ['nullable', 'string', 'max:1000'],
            'city' => ['nullable', 'string', 'max:100'],
            'google_maps_url' => ['nullable', 'string', 'max:2048', new HttpUrl],
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
        ];
    }
}
