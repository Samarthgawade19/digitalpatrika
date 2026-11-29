<?php

namespace App\Models;

use App\Enums\InvitationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invitation extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Customer-editable content only. Ownership (user_id), lifecycle (status,
     * published_at, expires_at, suspended_*), plan_id and slug are changed
     * exclusively through InvitationService / admin actions.
     */
    protected $fillable = [
        'bride_name', 'groom_name', 'bride_name_mr', 'groom_name_mr',
        'bride_title_mr', 'groom_title_mr', 'bride_about_mr', 'groom_about_mr',
        'wedding_at', 'timezone',
        'headline_mr', 'tagline_mr', 'introduction_mr', 'introduction_en',
        'message_mr', 'message_en', 'shloka_mr', 'closing_names_mr',
        'music_autoplay', 'theme_overrides', 'seo_title', 'seo_description',
    ];

    protected $attributes = [
        'status' => 'draft',
        'timezone' => 'Asia/Kolkata',
        'music_autoplay' => true,
        'builder_step' => 1,
    ];

    protected function casts(): array
    {
        return [
            'status' => InvitationStatus::class,
            'wedding_at' => 'datetime',
            'published_at' => 'datetime',
            'expires_at' => 'datetime',
            'suspended_at' => 'datetime',
            'music_autoplay' => 'boolean',
            'is_indexable' => 'boolean',
            'expiry_notified_at' => 'datetime',
            'theme_overrides' => 'array',
            'builder_step' => 'integer',
            'views_count' => 'integer',
            'shares_count' => 'integer',
        ];
    }

    // ------------------------------------------------------------------
    // Relationships
    // ------------------------------------------------------------------

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function sections(): HasMany
    {
        return $this->hasMany(InvitationSection::class)->orderBy('sort_order');
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class)->orderBy('sort_order')->orderBy('event_date')->orderBy('start_time');
    }

    public function venue(): HasOne
    {
        return $this->hasOne(Venue::class);
    }

    public function familyMembers(): HasMany
    {
        return $this->hasMany(FamilyMember::class)->orderBy('sort_order');
    }

    public function galleryImages(): HasMany
    {
        return $this->hasMany(GalleryImage::class)->orderBy('sort_order');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function views(): HasMany
    {
        return $this->hasMany(InvitationView::class);
    }

    public function shares(): HasMany
    {
        return $this->hasMany(InvitationShare::class);
    }

    public function musicTrack(): BelongsTo
    {
        return $this->belongsTo(MusicTrack::class);
    }

    public function bridePhoto(): BelongsTo
    {
        return $this->belongsTo(MediaFile::class, 'bride_photo_id');
    }

    public function groomPhoto(): BelongsTo
    {
        return $this->belongsTo(MediaFile::class, 'groom_photo_id');
    }

    public function couplePhoto(): BelongsTo
    {
        return $this->belongsTo(MediaFile::class, 'couple_photo_id');
    }

    public function heroBackground(): BelongsTo
    {
        return $this->belongsTo(MediaFile::class, 'hero_background_id');
    }

    // ------------------------------------------------------------------
    // Scopes
    // ------------------------------------------------------------------

    /** Invitations that can be shown publicly right now. */
    public function scopeLive(Builder $query): Builder
    {
        return $query->where('status', InvitationStatus::Published->value)
            ->where(fn (Builder $q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()));
    }

    public function scopeOwnedBy(Builder $query, User $user): Builder
    {
        return $query->where('user_id', $user->id);
    }

    // ------------------------------------------------------------------
    // State helpers
    // ------------------------------------------------------------------

    public function isPublished(): bool
    {
        return $this->status === InvitationStatus::Published;
    }

    public function isSuspended(): bool
    {
        return $this->status === InvitationStatus::Suspended;
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    /** True when guests may view the public page. */
    public function isLive(): bool
    {
        return $this->isPublished() && ! $this->isExpired();
    }

    public function publicUrl(): string
    {
        return route('invitations.public.show', $this->slug);
    }

    /** "Nandini Weds Mahendra" style English title (falls back to Marathi names). */
    /**
     * "Nandini Weds Mahendra" when both English names exist; otherwise the
     * Marathi names joined naturally, e.g. "प्रिया आणि राहुल".
     */
    public function coupleTitle(): string
    {
        if ($this->bride_name && $this->groom_name) {
            return $this->bride_name.' '.__('invitation.weds').' '.$this->groom_name;
        }

        return trim(($this->brideDisplayName() ?? '').' '.__('invitation.and', [], 'mr').' '.($this->groomDisplayName() ?? ''));
    }

    public function brideDisplayName(): ?string
    {
        return $this->bride_name_mr ?: $this->bride_name;
    }

    public function groomDisplayName(): ?string
    {
        return $this->groom_name_mr ?: $this->groom_name;
    }
}
