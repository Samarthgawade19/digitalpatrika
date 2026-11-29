<?php

namespace App\Services;

use App\Models\Invitation;
use App\Models\MediaFile;
use App\Models\MusicTrack;
use App\Support\Features;
use App\Support\VideoEmbed;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Background music, embedded video (YouTube/Vimeo) and the hero background
 * video. Every action checks the invitation's plan features server-side.
 */
class InvitationMediaService
{
    public function __construct(
        private MediaService $media,
        private ActivityLogger $activity,
    ) {}

    /** @return array{music: bool, video: bool, background_video: bool} */
    public function features(Invitation $invitation): array
    {
        // Plan limits off (managed service): every invitation gets every feature.
        if (! Features::planLimits()) {
            return ['music' => true, 'video' => true, 'background_video' => true];
        }

        $plan = $invitation->plan;

        return [
            'music' => (bool) $plan?->allows_music,
            'video' => (bool) $plan?->allows_video,
            'background_video' => (bool) $plan?->allows_background_video,
        ];
    }

    // ------------------------------------------------------------------
    // Music
    // ------------------------------------------------------------------

    public function uploadMusic(Invitation $invitation, UploadedFile $file, ?string $title = null): MusicTrack
    {
        $this->requireFeature($invitation, 'music', 'music');

        $media = $this->media->storeAudio($invitation->user, $file);
        $track = new MusicTrack([
            'title' => $title ?: pathinfo((string) $media->original_name, PATHINFO_FILENAME) ?: 'Music',
        ]);
        $track->mediaFile()->associate($media);
        $track->user()->associate($invitation->user);
        $track->save();

        $this->selectMusic($invitation, $track);
        $this->activity->log('invitation.music_uploaded', $invitation, ['track' => $track->id]);

        return $track;
    }

    /** Only admin-library tracks or the owner's own uploads can be selected. */
    public function selectMusic(Invitation $invitation, MusicTrack $track): Invitation
    {
        $this->requireFeature($invitation, 'music', 'music_track_id');

        $allowed = MusicTrack::availableTo($invitation->user)->whereKey($track->id)->exists();
        if (! $allowed) {
            throw ValidationException::withMessages(['music_track_id' => __('validation.exists', ['attribute' => __('validation.attributes.music')])]);
        }

        $invitation->forceFill(['music_track_id' => $track->id])->save();

        return $invitation;
    }

    public function removeMusic(Invitation $invitation): Invitation
    {
        $invitation->forceFill(['music_track_id' => null])->save();

        return $invitation;
    }

    /** Delete one of the owner's uploaded tracks (never an admin library track). */
    public function deleteOwnTrack(Invitation $invitation, MusicTrack $track): void
    {
        if ($track->user_id !== $invitation->user_id) {
            abort(404);
        }

        DB::transaction(function () use ($track) {
            // Model saves (not a bulk update) so each affected page cache is invalidated.
            Invitation::where('music_track_id', $track->id)->get()
                ->each(fn (Invitation $i) => $i->forceFill(['music_track_id' => null])->save());
            $media = $track->mediaFile;
            $track->delete();
            if ($media) {
                $this->media->delete($media);
            }
        });
    }

    public function setAutoplay(Invitation $invitation, bool $autoplay): Invitation
    {
        $invitation->forceFill(['music_autoplay' => $autoplay])->save();

        return $invitation;
    }

    // ------------------------------------------------------------------
    // Embedded video (YouTube / Vimeo)
    // ------------------------------------------------------------------

    public function setVideoUrl(Invitation $invitation, ?string $url): Invitation
    {
        if (blank($url)) {
            $invitation->forceFill(['video_provider' => null, 'video_id' => null])->save();

            return $invitation;
        }

        $this->requireFeature($invitation, 'video', 'video_url');

        $parsed = VideoEmbed::parse($url);
        if (! $parsed) {
            throw ValidationException::withMessages(['video_url' => __('media.invalid_video_url')]);
        }

        $invitation->forceFill(['video_provider' => $parsed['provider'], 'video_id' => $parsed['id']])->save();

        return $invitation;
    }

    // ------------------------------------------------------------------
    // Hero background video (uses the same hero slot as the cover photo)
    // ------------------------------------------------------------------

    public function setHeroVideo(Invitation $invitation, UploadedFile $file): Invitation
    {
        $this->requireFeature($invitation, 'background_video', 'video');

        $media = $this->media->storeVideo($invitation->user, $file);
        $oldId = $invitation->hero_background_id;
        $invitation->forceFill(['hero_background_id' => $media->id])->save();

        if ($oldId && ($old = MediaFile::find($oldId))) {
            $this->media->delete($old);
        }

        $this->activity->log('invitation.hero_video_uploaded', $invitation);

        return $invitation;
    }

    private function requireFeature(Invitation $invitation, string $feature, string $field): void
    {
        if (! $this->features($invitation)[$feature]) {
            throw ValidationException::withMessages([$field => __('media.plan_feature')]);
        }
    }
}
