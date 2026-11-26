{{-- One gallery image (lazy, responsive, opens lightbox). Expects $image (GalleryImage), $index --}}
@php($media = $image->mediaFile)
<a href="{{ $media->url('lg') }}" class="inv-gallery-item" data-lightbox data-index="{{ $index }}">
    <img src="{{ $media->url('md') }}"
        @if (! empty($media->conversions['sm'])) srcset="{{ $media->url('sm') }} 480w, {{ $media->url('md') }} 960w" sizes="(min-width: 768px) 25vw, 50vw" @endif
        alt="{{ $image->caption_mr ?: __('invitation.photo').' '.($index + 1) }}"
        @if ($media->width && $media->height) width="{{ $media->width }}" height="{{ $media->height }}" @endif
        loading="lazy" decoding="async">
</a>
