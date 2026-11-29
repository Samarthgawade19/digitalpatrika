<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SeoController extends Controller
{
    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /dashboard',
            'Disallow: /invitations',
            'Disallow: /orders',
            'Disallow: /profile',
            'Disallow: /webhooks',
            'Allow: /',
            '',
            'Sitemap: '.route('sitemap'),
        ];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    /**
     * Marketing pages + only those invitations that are live AND whose couple
     * opted in to search-engine visibility (privacy-first default).
     */
    public function sitemap(): Response
    {
        $xml = Cache::remember('sitemap.xml', 3600, function () {
            $urls = [['loc' => route('home'), 'lastmod' => now()->toAtomString(), 'priority' => '1.0']];

            Invitation::live()->where('is_indexable', true)
                ->select(['id', 'slug', 'updated_at'])
                ->orderBy('id')
                ->chunk(1000, function ($chunk) use (&$urls) {
                    foreach ($chunk as $invitation) {
                        $urls[] = ['loc' => $invitation->publicUrl(), 'lastmod' => $invitation->updated_at->toAtomString(), 'priority' => '0.6'];
                    }
                });

            return view('public.sitemap', ['urls' => $urls])->render();
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
