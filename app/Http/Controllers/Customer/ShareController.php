<?php

namespace App\Http\Controllers\Customer;

use App\Enums\BuilderStep;
use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Services\QrCodeService;
use App\Services\ShareService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** QR code downloads, printable QR card and the custom WhatsApp message (owner/admin only). */
class ShareController extends Controller
{
    public function __construct(
        private QrCodeService $qr,
        private ShareService $share,
    ) {}

    public function qrPng(Request $request, Invitation $invitation): Response
    {
        $size = (int) $request->integer('size', 800);

        return response($this->qr->png($invitation, $size), 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => $request->boolean('download')
                ? 'attachment; filename="'.$invitation->slug.'-qr.png"'
                : 'inline',
            'Cache-Control' => 'private, max-age=300',
        ]);
    }

    public function qrSvg(Invitation $invitation): Response
    {
        return response($this->qr->svg($invitation, 1000), 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="'.$invitation->slug.'-qr.svg"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function qrCard(Invitation $invitation): View
    {
        return view('customer.invitations.qr-card', [
            'invitation' => $invitation,
            'qr' => $this->qr->dataUri($invitation, 700),
        ]);
    }

    public function updateMessage(Request $request, Invitation $invitation): JsonResponse|RedirectResponse
    {
        $data = $request->validate(['share_message_mr' => ['nullable', 'string', 'max:1000']]);
        $invitation->forceFill(['share_message_mr' => $data['share_message_mr'] ?? null])->save();

        if ($request->expectsJson()) {
            return response()->json([
                'saved' => true,
                'message' => __('builder.autosaved'),
                'whatsapp_url' => $this->share->whatsappUrl($invitation),
                'preview' => $this->share->whatsappMessage($invitation),
            ]);
        }

        return redirect()->route('invitations.builder', [$invitation, BuilderStep::Publish])->with('success', __('builder.saved'));
    }
}
