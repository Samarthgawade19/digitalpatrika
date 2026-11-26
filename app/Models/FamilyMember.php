<?php

namespace App\Models;

use App\Enums\FamilySide;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FamilyMember extends Model
{
    use HasFactory;

    protected $fillable = ['side', 'relation_mr', 'names_mr', 'note_mr', 'sort_order'];

    protected function casts(): array
    {
        return ['side' => FamilySide::class];
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }
}
