<?php

declare(strict_types=1);

namespace TokenPay;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Writer\SvgWriter;

/**
 * QR-koodin generointi täysin paikallisesti palvelimella.
 * Ei käytä ulkopuolisia rajapintoja – endroid/qr-code laskee koodin PHP:llä.
 */
final class QrGenerator
{
    public static function dataUri(string $data): string
    {
        $result = Builder::create()
            ->writer(new SvgWriter())
            ->data($data)
            ->encoding(new Encoding('UTF-8'))
            ->errorCorrectionLevel(ErrorCorrectionLevel::High)
            ->size(260)
            ->margin(10)
            ->build();

        return $result->getDataUri();
    }
}
