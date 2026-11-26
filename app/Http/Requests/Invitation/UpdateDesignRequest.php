<?php

namespace App\Http\Requests\Invitation;

use App\Enums\SectionType;
use App\Templates\TemplateRegistry;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Palette choice (only palettes defined by the invitation's template) and the
 * section list in display order. Arbitrary colours/CSS are never accepted.
 */
class UpdateDesignRequest extends FormRequest
{
    public function rules(): array
    {
        $invitation = $this->route('invitation');
        $palettes = array_keys(app(TemplateRegistry::class)->palettes($invitation->template->key));

        return [
            'palette' => ['required', 'string', Rule::in($palettes)],
            'sections' => ['required', 'array', 'max:'.count(SectionType::cases())],
            'sections.*.type' => ['required', 'string', 'distinct', Rule::enum(SectionType::class)],
            'sections.*.enabled' => ['nullable', 'boolean'],
        ];
    }

    /** @return list<array{type: SectionType, enabled: bool}> in submitted order */
    public function sectionOrder(): array
    {
        return collect($this->validated('sections'))
            ->map(fn ($s) => ['type' => SectionType::from($s['type']), 'enabled' => (bool) ($s['enabled'] ?? false)])
            ->values()
            ->all();
    }
}
