<?php

namespace App\Services;

use App\Models\Event;
use App\Models\FamilyMember;
use App\Models\GalleryImage;
use App\Models\Invitation;
use App\Models\MediaFile;
use App\Models\Venue;
use App\Support\Features;
use App\Support\OrderedList;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Child content of an invitation: events, venue, family, gallery and photos.
 * Plan limits are enforced here (server side), not only in the UI.
 */
class InvitationContentService
{
    /** Photo slots on the invitation itself → column name. */
    public const PHOTO_SLOTS = [
        'bride' => 'bride_photo_id',
        'groom' => 'groom_photo_id',
        'couple' => 'couple_photo_id',
        'hero' => 'hero_background_id',
    ];

    public function __construct(
        private MediaService $media,
        private ActivityLogger $activity,
    ) {}

    /** @return array{events:int, gallery:int, family:int} */
    public function limits(Invitation $invitation): array
    {
        $fallback = config('nimantran.fallback_limits');
        $plan = $invitation->plan;

        // Plan limits off (managed service): generous server-protection caps only.
        if (! Features::planLimits()) {
            $caps = config('nimantran.unlimited_caps');

            return ['events' => $caps['max_events'], 'gallery' => $caps['max_gallery_images'], 'family' => $fallback['max_family_members']];
        }

        return [
            'events' => $plan?->max_events ?? $fallback['max_events'],
            'gallery' => $plan?->max_gallery_images ?? $fallback['max_gallery_images'],
            'family' => $fallback['max_family_members'],
        ];
    }

    // ------------------------------------------------------------------
    // Events
    // ------------------------------------------------------------------

    public function addEvent(Invitation $invitation, array $data): Event
    {
        $max = $this->limits($invitation)['events'];
        if ($invitation->events()->count() >= $max) {
            throw ValidationException::withMessages(['title_mr' => __('content.events.limit', ['max' => $max])]);
        }

        return $invitation->events()->create($data + ['sort_order' => OrderedList::nextPosition($invitation->events())]);
    }

    public function updateEvent(Event $event, array $data): Event
    {
        $event->update($data);

        return $event;
    }

    public function deleteEvent(Event $event): void
    {
        $event->delete();
    }

    public function moveEvent(Event $event, string $direction): void
    {
        OrderedList::move($event->invitation->events(), $event, $direction);
    }

    // ------------------------------------------------------------------
    // Venue (one per invitation)
    // ------------------------------------------------------------------

    public function saveVenue(Invitation $invitation, array $data): Venue
    {
        return $invitation->venue()->updateOrCreate([], $data);
    }

    // ------------------------------------------------------------------
    // Family
    // ------------------------------------------------------------------

    public function addFamilyMember(Invitation $invitation, array $data): FamilyMember
    {
        $max = $this->limits($invitation)['family'];
        if ($invitation->familyMembers()->count() >= $max) {
            throw ValidationException::withMessages(['names_mr' => __('content.family.limit', ['max' => $max])]);
        }

        return $invitation->familyMembers()->create($data + ['sort_order' => OrderedList::nextPosition($invitation->familyMembers())]);
    }

    public function updateFamilyMember(FamilyMember $member, array $data): FamilyMember
    {
        $member->update($data);

        return $member;
    }

    public function deleteFamilyMember(FamilyMember $member): void
    {
        $member->delete();
    }

    public function moveFamilyMember(FamilyMember $member, string $direction): void
    {
        // Moves within the same side (bride / groom) only.
        OrderedList::move($member->invitation->familyMembers()->where('side', $member->side->value), $member, $direction);
    }

    // ------------------------------------------------------------------
    // Gallery
    // ------------------------------------------------------------------

    /**
     * @param  array<int, UploadedFile>  $files
     * @return array<int, GalleryImage>
     */
    public function addGalleryImages(Invitation $invitation, array $files): array
    {
        $max = $this->limits($invitation)['gallery'];
        $existing = $invitation->galleryImages()->count();
        if ($existing + count($files) > $max) {
            throw ValidationException::withMessages(['photos' => __('media.limit_reached', ['max' => $max])]);
        }

        $created = [];
        $position = OrderedList::nextPosition($invitation->galleryImages());
        foreach (array_values($files) as $i => $file) {
            $media = $this->media->storeImage($invitation->user, $file, 'gallery', "photos.{$i}");

            $image = new GalleryImage(['sort_order' => $position++]);
            $image->invitation()->associate($invitation);
            $image->mediaFile()->associate($media);
            $image->save();
            $created[] = $image->setRelation('mediaFile', $media);
        }

        $this->activity->log('invitation.gallery_uploaded', $invitation, ['count' => count($created)]);

        return $created;
    }

    public function updateGalleryCaption(GalleryImage $image, ?string $caption): GalleryImage
    {
        $image->update(['caption_mr' => $caption]);

        return $image;
    }

    public function deleteGalleryImage(GalleryImage $image): void
    {
        $media = $image->mediaFile;
        $image->delete();
        if ($media) {
            $this->media->delete($media);
        }
    }

    /** @param array<int, int|string> $orderedIds */
    public function reorderGallery(Invitation $invitation, array $orderedIds): void
    {
        OrderedList::apply($invitation->galleryImages(), $orderedIds);
    }

    // ------------------------------------------------------------------
    // Single photos (bride / groom / couple / hero background)
    // ------------------------------------------------------------------

    public function setPhoto(Invitation $invitation, string $slot, UploadedFile $file): Invitation
    {
        $column = self::PHOTO_SLOTS[$slot];
        $media = $this->media->storeImage($invitation->user, $file, "photo-{$slot}");

        $old = DB::transaction(function () use ($invitation, $column, $media) {
            $oldId = $invitation->{$column};
            $invitation->forceFill([$column => $media->id])->save();

            return $oldId;
        });

        $this->deleteMediaIfUnused($old);

        return $invitation;
    }

    public function removePhoto(Invitation $invitation, string $slot): Invitation
    {
        $column = self::PHOTO_SLOTS[$slot];
        $old = $invitation->{$column};
        $invitation->forceFill([$column => null])->save();
        $this->deleteMediaIfUnused($old);

        return $invitation;
    }

    private function deleteMediaIfUnused(?int $mediaId): void
    {
        if ($mediaId && ($media = MediaFile::find($mediaId))) {
            $this->media->delete($media);
        }
    }
}
