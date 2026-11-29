<?php

namespace App\Http\Controllers\Customer;

use App\Enums\BuilderStep;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Customer\Concerns\RespondsToBuilder;
use App\Models\Invitation;
use App\Models\MusicTrack;
use App\Rules\UploadRules;
use App\Services\InvitationMediaService;
use App\Support\VideoEmbed;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Builder step 8: music, video link and hero background video. */
class MediaController extends Controller
{
    use RespondsToBuilder;

    public function __construct(private InvitationMediaService $media) {}

    public function uploadMusic(Request $request, Invitation $invitation): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'music' => UploadRules::audio(),
            'title' => ['nullable', 'string', 'max:150'],
        ]);
        $track = $this->media->uploadMusic($invitation->loadMissing('plan', 'user'), $request->file('music'), $data['title'] ?? null);

        return $this->done($request, $invitation, BuilderStep::Media, __('content.media.music_saved'), [
            'track' => ['id' => $track->id, 'title' => $track->title, 'url' => $track->mediaFile->url()],
        ]);
    }

    public function selectMusic(Request $request, Invitation $invitation): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'music_track_id' => ['nullable', 'integer'],
            'music_autoplay' => ['nullable', 'boolean'],
        ]);
        $invitation->loadMissing('plan', 'user');

        if (empty($data['music_track_id'])) {
            $this->media->removeMusic($invitation);
        } else {
            $this->media->selectMusic($invitation, MusicTrack::findOrFail($data['music_track_id']));
        }
        $this->media->setAutoplay($invitation, (bool) ($data['music_autoplay'] ?? false));

        return $this->done($request, $invitation, BuilderStep::Media, __('builder.autosaved'));
    }

    public function deleteTrack(Request $request, Invitation $invitation, MusicTrack $track): JsonResponse|RedirectResponse
    {
        $this->media->deleteOwnTrack($invitation, $track);

        return $this->done($request, $invitation, BuilderStep::Media, __('content.media.track_deleted'));
    }

    public function updateVideo(Request $request, Invitation $invitation): JsonResponse|RedirectResponse
    {
        $data = $request->validate(['video_url' => ['nullable', 'string', 'max:500']]);
        $this->media->setVideoUrl($invitation->loadMissing('plan'), $data['video_url'] ?? null);

        return $this->done($request, $invitation, BuilderStep::Media, __('builder.autosaved'), [
            'embed' => VideoEmbed::embedUrl($invitation->video_provider, $invitation->video_id),
        ]);
    }

    public function uploadHeroVideo(Request $request, Invitation $invitation): JsonResponse|RedirectResponse
    {
        $request->validate(['video' => UploadRules::video()]);
        $this->media->setHeroVideo($invitation->loadMissing('plan', 'user'), $request->file('video'));

        return $this->done($request, $invitation, BuilderStep::Media, __('content.media.hero_video_saved'), [
            'url' => $invitation->fresh()->heroBackground?->url(),
        ]);
    }
}
