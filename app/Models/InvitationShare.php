<?php

namespace App\Models;

use App\Enums\ShareChannel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvitationShare extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['channel', 'visitor_hash'];

    protected function casts(): array
    {
        return ['channel' => ShareChannel::class];
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }
}
