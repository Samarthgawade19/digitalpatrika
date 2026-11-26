<?php

namespace App\Models;

use App\Enums\SectionType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TemplateSection extends Model
{
    protected $fillable = [
        'template_id', 'section_type', 'is_default_enabled', 'sort_order', 'default_settings',
    ];

    protected function casts(): array
    {
        return [
            'section_type' => SectionType::class,
            'is_default_enabled' => 'boolean',
            'default_settings' => 'array',
        ];
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }
}
