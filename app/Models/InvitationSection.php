<?php

namespace App\Models;

use App\Enums\SectionType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvitationSection extends Model
{
    protected $fillable = ['section_type', 'enabled', 'sort_order', 'heading_mr', 'settings'];

    protected function casts(): array
    {
        return [
            'section_type' => SectionType::class,
            'enabled' => 'boolean',
            'settings' => 'array',
        ];
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }
}
