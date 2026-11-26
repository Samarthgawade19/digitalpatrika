<?php

namespace App\Models;

use App\Enums\MediaKind;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class MediaFile extends Model
{
    use HasUuids, SoftDeletes;

    /**
     * Storage location fields (disk/path) are set only by the upload service,
     * never from request input.
     */
    protected $fillable = [
        'kind', 'collection', 'mime_type', 'extension', 'size_bytes',
        'width', 'height', 'duration_seconds', 'conversions', 'original_name',
    ];

    protected function casts(): array
    {
        return [
            'kind' => MediaKind::class,
            'conversions' => 'array',
            'size_bytes' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
            'duration_seconds' => 'integer',
        ];
    }

    /** UUID lives in its own column; the integer id stays the primary key. */
    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function url(?string $conversion = null): string
    {
        $path = $conversion && isset($this->conversions[$conversion])
            ? $this->conversions[$conversion]
            : $this->path;

        return Storage::disk($this->disk)->url($path);
    }

    public function isImage(): bool
    {
        return $this->kind === MediaKind::Image;
    }

    public function isVideo(): bool
    {
        return $this->kind === MediaKind::Video;
    }
}
