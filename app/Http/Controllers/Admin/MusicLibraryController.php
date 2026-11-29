<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\MusicTrack;
use App\Rules\UploadRules;
use App\Services\ActivityLogger;
use App\Services\MediaService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Shared music library (tracks with user_id = null are available to every customer). */
class MusicLibraryController extends Controller
{
    public function __construct(
        private MediaService $media,
        private ActivityLogger $activity,
    ) {}

    public function index(): View
    {
        $tracks = MusicTrack::whereNull('user_id')->with('mediaFile')->orderBy('sort_order')->get();
        $usage = Invitation::whereIn('music_track_id', $tracks->pluck('id'))->selectRaw('music_track_id, COUNT(*) as c')->groupBy('music_track_id')->pluck('c', 'music_track_id');

        return view('admin.media.index', compact('tracks', 'usage'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'music' => UploadRules::audio(),
            'title' => ['required', 'string', 'max:150'],
            'title_mr' => ['nullable', 'string', 'max:150'],
            'artist' => ['nullable', 'string', 'max:150'],
        ]);

        // Library files are owned by the admin who uploaded them, but the track has no owner (shared).
        $media = $this->media->storeAudio($request->user(), $request->file('music'), 'library');
        $track = new MusicTrack([
            'title' => $data['title'], 'title_mr' => $data['title_mr'] ?? null, 'artist' => $data['artist'] ?? null,
            'sort_order' => (int) MusicTrack::whereNull('user_id')->max('sort_order') + 1,
        ]);
        $track->mediaFile()->associate($media);
        $track->save();

        $this->activity->log('admin.music_added', $track, ['title' => $track->title]);

        return back()->with('success', __('admin.media.added'));
    }

    public function toggle(MusicTrack $track): RedirectResponse
    {
        abort_unless($track->user_id === null, 404);
        $track->update(['is_active' => ! $track->is_active]);

        return back()->with('success', __('admin.common.saved'));
    }

    public function destroy(MusicTrack $track): RedirectResponse
    {
        abort_unless($track->user_id === null, 404);

        DB::transaction(function () use ($track) {
            Invitation::where('music_track_id', $track->id)->update(['music_track_id' => null]);
            $media = $track->mediaFile;
            $track->delete();
            if ($media) {
                $this->media->delete($media);
            }
        });
        $this->activity->log('admin.music_deleted', null, ['title' => $track->title]);

        return back()->with('success', __('admin.common.deleted'));
    }
}
