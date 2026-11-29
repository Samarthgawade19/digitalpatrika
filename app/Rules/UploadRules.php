<?php

namespace App\Rules;

/**
 * Central upload validation rules. Extension AND content-sniffed MIME type are
 * both checked; SVG is never accepted (it can carry scripts).
 */
final class UploadRules
{
    public static function image(bool $required = true): array
    {
        $cfg = config('nimantran.uploads');

        return [
            $required ? 'required' : 'nullable',
            'file',
            'max:'.$cfg['max_image_kb'],
            'extensions:'.implode(',', $cfg['image_extensions']),
            'mimes:'.implode(',', $cfg['image_extensions']),
            'mimetypes:'.implode(',', $cfg['image_mimes']),
            'dimensions:min_width=200,min_height=200,max_width=10000,max_height=10000',
        ];
    }

    public static function audio(): array
    {
        $cfg = config('nimantran.uploads');

        return [
            'required', 'file',
            'max:'.$cfg['max_audio_kb'],
            'extensions:'.implode(',', $cfg['audio_extensions']),
            'mimetypes:'.implode(',', $cfg['audio_mimes']),
        ];
    }

    public static function video(): array
    {
        $cfg = config('nimantran.uploads');

        return [
            'required', 'file',
            'max:'.$cfg['max_video_kb'],
            'extensions:'.implode(',', $cfg['video_extensions']),
            'mimetypes:'.implode(',', $cfg['video_mimes']),
        ];
    }
}
