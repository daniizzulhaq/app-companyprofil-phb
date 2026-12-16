<?php

namespace Database\Seeders\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Membuat gambar contoh bernuansa brand (navy + emas, pola jaringan low-poly)
 * agar website langsung terlihat jadi setelah seeding. Ganti dari panel admin.
 */
class PlaceholderImage
{
    public static function make(string $path, int $seed, string $variant = 'web', int $w = 1200, int $h = 800): string
    {
        mt_srand($seed);
        $img = imagecreatetruecolor($w, $h);
        imagealphablending($img, true);

        // Gradient diagonal navy
        $from = [11 + mt_rand(0, 8), 46 + mt_rand(-6, 10), 111 + mt_rand(-10, 14)];
        $to = [7, 29, 71];
        for ($y = 0; $y < $h; $y++) {
            $t = $y / $h;
            $c = imagecolorallocate($img,
                (int) ($from[0] + ($to[0] - $from[0]) * $t),
                (int) ($from[1] + ($to[1] - $from[1]) * $t),
                (int) ($from[2] + ($to[2] - $from[2]) * $t));
            imageline($img, 0, $y, $w, $y, $c);
        }

        // Low-poly triangles
        for ($i = 0; $i < 16; $i++) {
            $gold = $i % 3 === 0;
            $color = $gold
                ? imagecolorallocatealpha($img, 212, 160, 60, mt_rand(100, 118))
                : imagecolorallocatealpha($img, 255, 255, 255, mt_rand(116, 124));
            $cx = mt_rand(0, $w);
            $cy = mt_rand(0, $h);
            $s = mt_rand(80, 260);
            imagefilledpolygon($img, [
                $cx, $cy,
                $cx + mt_rand(-$s, $s), $cy + mt_rand(-$s, $s),
                $cx + mt_rand(-$s, $s), $cy + mt_rand(-$s, $s),
            ], $color);
        }

        // Network nodes + links
        $nodes = [];
        for ($i = 0; $i < 34; $i++) {
            $nodes[] = [mt_rand(0, $w), mt_rand(0, $h)];
        }
        $line = imagecolorallocatealpha($img, 255, 255, 255, 108);
        imagesetthickness($img, 1);
        foreach ($nodes as $a => [$x1, $y1]) {
            foreach ($nodes as $b => [$x2, $y2]) {
                if ($b > $a && hypot($x2 - $x1, $y2 - $y1) < 220) {
                    imageline($img, $x1, $y1, $x2, $y2, $line);
                }
            }
        }
        $dot = imagecolorallocatealpha($img, 212, 160, 60, 30);
        foreach ($nodes as [$x, $y]) {
            imagefilledellipse($img, $x, $y, 7, 7, $dot);
        }

        match ($variant) {
            'web' => self::browser($img, $w, $h),
            'mobile' => self::phones($img, $w, $h),
            default => null,
        };

        ob_start();
        imagewebp($img, null, 82);
        $data = ob_get_clean();
        imagedestroy($img);

        Storage::disk('public')->put($path, $data);

        return $path;
    }

    private static function browser($img, int $w, int $h): void
    {
        $white = imagecolorallocate($img, 255, 255, 255);
        $bar = imagecolorallocate($img, 241, 245, 249);
        $gray = imagecolorallocate($img, 226, 232, 240);
        $navy = imagecolorallocate($img, 11, 46, 111);
        $gold = imagecolorallocate($img, 212, 160, 60);
        $shadow = imagecolorallocatealpha($img, 0, 0, 0, 100);

        $bw = (int) ($w * 0.66);
        $bh = (int) ($h * 0.62);
        $x = (int) (($w - $bw) / 2);
        $y = (int) (($h - $bh) / 2) + 20;

        imagefilledrectangle($img, $x + 14, $y + 18, $x + $bw + 14, $y + $bh + 18, $shadow);
        imagefilledrectangle($img, $x, $y, $x + $bw, $y + $bh, $white);
        imagefilledrectangle($img, $x, $y, $x + $bw, $y + 36, $bar);
        foreach ([[239, 68, 68], [234, 179, 8], [34, 197, 94]] as $i => [$r, $g, $b]) {
            imagefilledellipse($img, $x + 22 + $i * 20, $y + 18, 11, 11, imagecolorallocate($img, $r, $g, $b));
        }
        // Hero block
        imagefilledrectangle($img, $x + 24, $y + 60, $x + $bw - 24, $y + (int) ($bh * 0.48), $navy);
        imagefilledrectangle($img, $x + 48, $y + 90, $x + (int) ($bw * 0.45), $y + 108, $white);
        imagefilledrectangle($img, $x + 48, $y + 122, $x + (int) ($bw * 0.35), $y + 134, $gray);
        imagefilledrectangle($img, $x + 48, $y + 152, $x + 150, $y + 176, $gold);
        // Cards
        $cardW = (int) (($bw - 24 * 4) / 3);
        for ($i = 0; $i < 3; $i++) {
            $cx = $x + 24 + $i * ($cardW + 24);
            $cy = $y + (int) ($bh * 0.48) + 24;
            imagefilledrectangle($img, $cx, $cy, $cx + $cardW, $y + $bh - 24, $bar);
            imagefilledrectangle($img, $cx + 16, $cy + 16, $cx + 48, $cy + 48, $i === 1 ? $gold : $navy);
            imagefilledrectangle($img, $cx + 16, $cy + 64, $cx + $cardW - 32, $cy + 74, $gray);
            imagefilledrectangle($img, $cx + 16, $cy + 86, $cx + (int) ($cardW * 0.6), $cy + 96, $gray);
        }
    }

    private static function phones($img, int $w, int $h): void
    {
        $white = imagecolorallocate($img, 255, 255, 255);
        $frame = imagecolorallocate($img, 15, 23, 42);
        $gray = imagecolorallocate($img, 226, 232, 240);
        $bar = imagecolorallocate($img, 241, 245, 249);
        $navy = imagecolorallocate($img, 11, 46, 111);
        $gold = imagecolorallocate($img, 212, 160, 60);
        $shadow = imagecolorallocatealpha($img, 0, 0, 0, 100);

        $pw = (int) ($w * 0.2);
        $ph = (int) ($h * 0.74);
        $positions = [(int) ($w * 0.5 - $pw * 1.15), (int) ($w * 0.5 + $pw * 0.15)];

        foreach ($positions as $i => $px) {
            $py = (int) (($h - $ph) / 2) + ($i ? 40 : 0);
            imagefilledrectangle($img, $px + 12, $py + 16, $px + $pw + 12, $py + $ph + 16, $shadow);
            imagefilledrectangle($img, $px, $py, $px + $pw, $py + $ph, $frame);
            $sx = $px + 10;
            $sy = $py + 26;
            $sw = $pw - 20;
            $sh = $ph - 46;
            imagefilledrectangle($img, $sx, $sy, $sx + $sw, $sy + $sh, $white);
            imagefilledrectangle($img, $px + (int) ($pw / 2) - 24, $py + 10, $px + (int) ($pw / 2) + 24, $py + 16, imagecolorallocate($img, 51, 65, 85));
            imagefilledrectangle($img, $sx, $sy, $sx + $sw, $sy + (int) ($sh * 0.3), $i ? $gold : $navy);
            imagefilledrectangle($img, $sx + 14, $sy + 22, $sx + (int) ($sw * 0.7), $sy + 34, $white);
            for ($r = 0; $r < 4; $r++) {
                $ry = $sy + (int) ($sh * 0.34) + $r * (int) ($sh * 0.15);
                imagefilledrectangle($img, $sx + 12, $ry, $sx + $sw - 12, $ry + (int) ($sh * 0.12), $bar);
                imagefilledellipse($img, $sx + 32, $ry + (int) ($sh * 0.06), 26, 26, $r % 2 ? $gold : $navy);
                imagefilledrectangle($img, $sx + 54, $ry + 14, $sx + $sw - 28, $ry + 22, $gray);
            }
        }
    }
}
