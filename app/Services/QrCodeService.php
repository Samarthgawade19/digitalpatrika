<?php

namespace App\Services;

use App\Models\Invitation;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;

/**
 * QR codes pointing at the public invitation URL (https://domain/{slug}).
 * Uses endroid/qr-code; no hand-written QR encoding.
 *
 * No text label is drawn into the image on purpose: GD cannot shape
 * Devanagari, so Marathi captions are rendered in HTML (print card) instead.
 */
class QrCodeService
{
    public function png(Invitation $invitation, int $size = 600): string
    {
        return (new PngWriter)->write($this->qr($invitation, $size))->getString();
    }

    public function svg(Invitation $invitation, int $size = 600): string
    {
        return (new SvgWriter)->write($this->qr($invitation, $size), options: [SvgWriter::WRITER_OPTION_EXCLUDE_XML_DECLARATION => true])->getString();
    }

    public function dataUri(Invitation $invitation, int $size = 600): string
    {
        return 'data:image/png;base64,'.base64_encode($this->png($invitation, $size));
    }

    private function qr(Invitation $invitation, int $size): QrCode
    {
        $size = max(150, min(2000, $size));
        // endroid draws the margin outside `size`; subtract it so the image is exactly $size px.
        $margin = (int) round($size / 20);

        return new QrCode(
            data: $invitation->publicUrl(),
            // Invitation URLs are ASCII-only (slug rules), so ISO-8859-1 avoids the UTF-8
            // ECI header that some older phone scanner apps fail to read.
            encoding: new Encoding('ISO-8859-1'),
            // "Medium" survives printing on cards and small smudges.
            errorCorrectionLevel: ErrorCorrectionLevel::Medium,
            size: $size - 2 * $margin,
            margin: $margin,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
            foregroundColor: new Color(40, 16, 24),
            backgroundColor: new Color(255, 255, 255),
        );
    }
}
