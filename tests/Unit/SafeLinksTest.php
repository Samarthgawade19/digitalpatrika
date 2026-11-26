<?php

namespace Tests\Unit;

use App\Support\SafeUrl;
use App\Support\VideoEmbed;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class SafeLinksTest extends TestCase
{
    public static function unsafeUrls(): array
    {
        return [['javascript:alert(1)'], ['JavaScript:alert(1)'], ['data:text/html,<script>'], ['vbscript:x'], ['//evil.com'], ['ftp://x.com/a'], ['not a url'], ['']];
    }

    #[DataProvider('unsafeUrls')]
    public function test_unsafe_urls_are_rejected(string $url): void
    {
        $this->assertNull(SafeUrl::http($url));
    }

    public function test_http_urls_are_allowed(): void
    {
        $this->assertSame('https://maps.app.goo.gl/abc123', SafeUrl::http(' https://maps.app.goo.gl/abc123 '));
    }

    public function test_map_link_falls_back_to_coordinates(): void
    {
        $this->assertSame('https://www.google.com/maps/search/?api=1&query=20.0193%2C73.8167', SafeUrl::mapLink('javascript:x', 20.0193, 73.8167));
        $this->assertNull(SafeUrl::mapLink(null, null, null));
    }

    public static function videoUrls(): array
    {
        return [
            ['https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'youtube', 'dQw4w9WgXcQ'],
            ['https://youtu.be/dQw4w9WgXcQ?t=10', 'youtube', 'dQw4w9WgXcQ'],
            ['https://m.youtube.com/watch?v=dQw4w9WgXcQ&feature=share', 'youtube', 'dQw4w9WgXcQ'],
            ['https://www.youtube.com/shorts/dQw4w9WgXcQ', 'youtube', 'dQw4w9WgXcQ'],
            ['https://www.youtube.com/embed/dQw4w9WgXcQ', 'youtube', 'dQw4w9WgXcQ'],
            ['https://vimeo.com/76979871', 'vimeo', '76979871'],
            ['https://player.vimeo.com/video/76979871', 'vimeo', '76979871'],
        ];
    }

    #[DataProvider('videoUrls')]
    public function test_video_urls_are_parsed(string $url, string $provider, string $id): void
    {
        $this->assertSame(['provider' => $provider, 'id' => $id], VideoEmbed::parse($url));
    }

    public function test_bad_video_urls_are_rejected(): void
    {
        foreach (['https://evil.com/watch?v=dQw4w9WgXcQ', 'https://www.youtube.com/watch?v=short', 'javascript:alert(1)', 'https://youtu.be/"><script>'] as $url) {
            $this->assertNull(VideoEmbed::parse($url), $url);
        }
        $this->assertNull(VideoEmbed::embedUrl('youtube', '"><script>'));
        $this->assertNull(VideoEmbed::embedUrl('dailymotion', 'x7tgad0'));
    }
}
