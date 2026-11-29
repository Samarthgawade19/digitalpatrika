<?php

namespace App\Http\Controllers\Customer;

use App\Enums\BuilderStep;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Customer\Concerns\RespondsToBuilder;
use App\Http\Requests\Invitation\GalleryUploadRequest;
use App\Models\GalleryImage;
use App\Models\Invitation;
use App\Services\InvitationContentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    use RespondsToBuilder;

    public function __construct(private InvitationContentService $content) {}

    public function store(GalleryUploadRequest $request, Invitation $invitation): JsonResponse|RedirectResponse
    {
        $images = $this->content->addGalleryImages($invitation->loadMissing('plan', 'user'), $request->file('photos'));

        return $this->done($request, $invitation, BuilderStep::Gallery, trans_choice('content.gallery.uploaded', count($images), ['count' => count($images)]), [
            'images' => collect($images)->map(fn (GalleryImage $img) => $this->present($invitation, $img))->all(),
        ]);
    }

    public function update(Request $request, Invitation $invitation, GalleryImage $galleryImage): JsonResponse|RedirectResponse
    {
        $caption = $request->validate(['caption_mr' => ['nullable', 'string', 'max:255']])['caption_mr'] ?? null;
        $this->content->updateGalleryCaption($galleryImage, $caption);

        return $this->done($request, $invitation, BuilderStep::Gallery, __('builder.autosaved'));
    }

    public function destroy(Request $request, Invitation $invitation, GalleryImage $galleryImage): JsonResponse|RedirectResponse
    {
        $this->content->deleteGalleryImage($galleryImage);

        return $this->done($request, $invitation, BuilderStep::Gallery, __('content.gallery.deleted'));
    }

    public function reorder(Request $request, Invitation $invitation): JsonResponse|RedirectResponse
    {
        $ids = $request->validate([
            'order' => ['required', 'array', 'max:500'],
            'order.*' => ['integer'],
        ])['order'];

        $this->content->reorderGallery($invitation, $ids);

        return $this->done($request, $invitation, BuilderStep::Gallery, __('content.moved'));
    }

    /** Data the gallery UI needs to render a new thumbnail. */
    private function present(Invitation $invitation, GalleryImage $image): array
    {
        return [
            'id' => $image->id,
            'thumb' => $image->mediaFile->url('sm'),
            'caption' => $image->caption_mr,
            'update_url' => route('invitations.gallery.update', [$invitation, $image]),
            'delete_url' => route('invitations.gallery.destroy', [$invitation, $image]),
        ];
    }
}
