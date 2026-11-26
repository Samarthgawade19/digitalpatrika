<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Plan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code', 'name', 'name_mr', 'description', 'description_mr',
        'price', 'currency', 'validity_days',
        'max_gallery_images', 'max_events',
        'allows_music', 'allows_video', 'allows_background_video',
        'allows_premium_templates', 'removes_branding',
        'is_active', 'is_featured', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'validity_days' => 'integer',
            'max_gallery_images' => 'integer',
            'max_events' => 'integer',
            'allows_music' => 'boolean',
            'allows_video' => 'boolean',
            'allows_background_video' => 'boolean',
            'allows_premium_templates' => 'boolean',
            'removes_branding' => 'boolean',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function isFree(): bool
    {
        return $this->price === 0;
    }

    public function displayName(): string
    {
        return app()->getLocale() === 'mr' && $this->name_mr ? $this->name_mr : $this->name;
    }

    public function formattedPrice(): string
    {
        return Money::format($this->price, $this->currency);
    }
}
