<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Setting;
use App\Models\Template;
use App\Services\InvitationRenderer;
use App\Support\Features;
use App\Support\SampleInvitation;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/** Marketing / information pages of the public website. */
class PageController extends Controller
{
    public function about(): View
    {
        return view('public.pages.about');
    }

    public function templates(): View
    {
        return view('public.pages.templates', ['templates' => Template::active()->get()]);
    }

    /** Live demo of a template rendered from in-memory sample data (no customer data). */
    public function templateDemo(Template $template, InvitationRenderer $renderer): Response
    {
        abort_unless($template->is_active, 404);
        $template->loadMissing('sections');

        // Managed-service mode: the demo carries an "order this template on WhatsApp" bar.
        $orderUrl = Features::selfService() ? null : Features::orderUrl($template->displayName());

        // Debug mode (local): always re-render so template edits show immediately.
        // ?nophotos=1 (debug only) shows how the template looks without any photos.
        $html = config('app.debug') ? $renderer->render(SampleInvitation::make($template, ! request()->boolean('nophotos')), orderUrl: $orderUrl) : Cache::remember(
            'template-demo:'.$template->id.':'.$template->updated_at?->timestamp.':'.app()->getLocale().':'.md5((string) $orderUrl),
            3600,
            fn () => $renderer->render(SampleInvitation::make($template), orderUrl: $orderUrl),
        );

        return response($html)->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function pricing(): View
    {
        return view('public.pages.pricing', ['plans' => Plan::active()->get()]);
    }

    public function faq(): View
    {
        return view('public.pages.faq');
    }

    public function contact(): View
    {
        return view('public.pages.contact', [
            'phone' => Setting::get('support.phone', config('nimantran.support.phone')),
            'email' => Setting::get('support.email', config('nimantran.support.email')),
            'whatsapp' => Setting::get('support.whatsapp', config('nimantran.support.whatsapp')),
        ]);
    }

    public function legal(string $page): View
    {
        return view('public.pages.legal', ['page' => $page]);
    }
}
