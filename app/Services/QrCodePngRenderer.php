<?php

namespace App\Services;

use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Encoder\Encoder;

class QrCodePngRenderer
{
    /**
     * Render QR content into a PNG binary, using GD so it works without Imagick.
     */
    public function render(string $content, int $size = 300, int $margin = 2): ?string
    {
        if (! extension_loaded('gd')) {
            return null;
        }

        $matrix = Encoder::encode($content, ErrorCorrectionLevel::H())->getMatrix();
        $modules = $matrix->getWidth();
        $moduleSize = max(1, intdiv($size, $modules + ($margin * 2)));
        $imageSize = ($modules + ($margin * 2)) * $moduleSize;

        $image = imagecreatetruecolor($imageSize, $imageSize);
        if (! $image) {
            return null;
        }

        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);
        imagefilledrectangle($image, 0, 0, $imageSize - 1, $imageSize - 1, $white);

        for ($y = 0; $y < $modules; $y++) {
            for ($x = 0; $x < $modules; $x++) {
                if ($matrix->get($x, $y) !== 1) {
                    continue;
                }

                $left = ($x + $margin) * $moduleSize;
                $top = ($y + $margin) * $moduleSize;
                imagefilledrectangle($image, $left, $top, $left + $moduleSize - 1, $top + $moduleSize - 1, $black);
            }
        }

        ob_start();
        imagepng($image, null, 9);
        $png = ob_get_clean();
        imagedestroy($image);

        return $png === false ? null : $png;
    }
}
