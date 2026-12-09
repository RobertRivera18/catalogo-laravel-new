<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageStore
{
    public static function save(UploadedFile $file, string $folder = 'products', int $max = 1200, int $quality = 82): string
    {
        $name = $folder.'/'.now()->format('YmdHis').'-'.Str::lower(Str::random(6));
        $data = @file_get_contents($file->getRealPath());
        $img = $data !== false && function_exists('imagecreatefromstring') ? @imagecreatefromstring($data) : false;

        if (! $img || ! function_exists('imagewebp')) {
            // Formato no soportado por GD (p. ej. SVG): se guarda tal cual
            $path = $name.'.'.($file->getClientOriginalExtension() ?: $file->extension());
            Storage::disk('uploads')->put($path, $data);

            return 'uploads/'.$path;
        }

        [$w, $h] = [imagesx($img), imagesy($img)];
        $scale = min(1, $max / max($w, $h));
        if ($scale < 1) {
            $nw = (int) round($w * $scale);
            $nh = (int) round($h * $scale);
            $dst = imagecreatetruecolor($nw, $nh);
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            imagecopyresampled($dst, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
            imagedestroy($img);
            $img = $dst;
        } else {
            imagepalettetotruecolor($img);
            imagesavealpha($img, true);
        }

        ob_start();
        imagewebp($img, null, $quality);
        $webp = ob_get_clean();
        imagedestroy($img);

        Storage::disk('uploads')->put($name.'.webp', $webp);

        return 'uploads/'.$name.'.webp';
    }
}
