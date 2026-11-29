<?php

namespace App\Services;

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class QrCodeService
{
    /**
     * Generate an SVG Data URI representation of a QR Code.
     * Perfect for Dompdf and web views without needing ext-gd.
     */
    public static function generateDataUri(string $data): string
    {
        $options = new QROptions([
            'svgUseFill' => true,
            'addQuietzone' => true,
        ]);

        return (new QRCode($options))->render($data);
    }
}
