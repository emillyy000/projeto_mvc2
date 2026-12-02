<?php

declare(strict_types=1);

namespace App\Models;

use InvalidArgumentException;
use RuntimeException;

final class ProfileAvatar
{
    private const DIRECTORY = __DIR__ . '/../private/avatars';

    public static function url(?string $reference): ?string
    {
        return self::path($reference) === null ? null : routine_url('profile/avatar', ['v' => $reference]);
    }

    public static function path(?string $reference): ?string
    {
        if ($reference === null || !preg_match('/\A(?:[a-f0-9]{64}|[a-f0-9]{64}\.jpg)\z/', $reference)) {
            return null;
        }

        $path = self::DIRECTORY . '/' . $reference;
        return is_file($path) && !is_link($path) ? $path : null;
    }

    public static function mimeType(string $reference): ?string
    {
        $path = self::path($reference);
        if ($path === null) {
            return null;
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($path);
        return in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true) ? $mime : null;
    }

    public static function store(array $upload): string
    {
        $tmp = $upload['tmp_name'] ?? null;
        if (($upload['error'] ?? null) !== UPLOAD_ERR_OK
            || ($upload['size'] ?? 0) > 5 * 1024 * 1024 || !is_string($tmp) || !is_uploaded_file($tmp)) {
            throw new InvalidArgumentException('Envie uma imagem de até 5 MB.');
        }

        $accepted = [IMAGETYPE_JPEG => 'image/jpeg', IMAGETYPE_PNG => 'image/png', IMAGETYPE_WEBP => 'image/webp'];
        $info = @getimagesize($tmp);
        if (!$info || !isset($accepted[$info[2]]) || $info[0] < 1 || $info[1] < 1
            || $info[0] > 6000 || $info[1] > 6000 || $info[0] * $info[1] > 25000000
            || (new \finfo(FILEINFO_MIME_TYPE))->file($tmp) !== $accepted[$info[2]]) {
            throw new InvalidArgumentException('Escolha uma imagem JPEG, PNG ou WebP válida, com até 6.000 pixels por lado e 25 megapixels.');
        }

        if (!function_exists('imagecreatefromstring')) {
            return self::storeOriginal($tmp);
        }

        $source = @imagecreatefromstring(file_get_contents($tmp));
        if (!$source) {
            throw new InvalidArgumentException('Não foi possível ler a imagem. Escolha outra foto.');
        }

        if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $orientation = (int) (@exif_read_data($tmp, 'IFD0')['Orientation'] ?? 1);
            if (in_array($orientation, [2, 4, 5, 7], true)) {
                imageflip($source, in_array($orientation, [4, 5], true) ? IMG_FLIP_VERTICAL : IMG_FLIP_HORIZONTAL);
            }
            $angle = [3 => 180, 5 => -90, 6 => -90, 7 => 90, 8 => 90][$orientation] ?? 0;
            if ($angle) {
                $source = imagerotate($source, $angle, 0) ?: $source;
            }
        }

        $side = min(imagesx($source), imagesy($source));
        $size = min($side, 384);
        $thumbnail = imagecreatetruecolor($size, $size);
        imagefill($thumbnail, 0, 0, imagecolorallocate($thumbnail, 253, 248, 242));
        imagecopyresampled($thumbnail, $source, 0, 0, intdiv(imagesx($source) - $side, 2),
            intdiv(imagesy($source) - $side, 2), $size, $size, $side, $side);

        $reference = bin2hex(random_bytes(32)) . '.jpg';
        $path = self::DIRECTORY . '/' . $reference;
        $file = @fopen($path, 'xb');
        if (!$file) {
            throw new RuntimeException('Armazenamento de avatares indisponível.');
        }
        $saved = chmod($path, 0600) && imagejpeg($thumbnail, $file, 88);
        fclose($file);
        if (!$saved || !filesize($path)) {
            self::remove($reference);
            throw new RuntimeException('Falha ao gravar a imagem.');
        }
        return $reference;
    }

    private static function storeOriginal(string $tmp): string
    {
        $reference = bin2hex(random_bytes(32));
        $path = self::DIRECTORY . '/' . $reference;
        if (!@move_uploaded_file($tmp, $path)) {
            throw new RuntimeException('Armazenamento de avatares indisponível.');
        }

        @chmod($path, 0600);
        if (!is_file($path) || (filesize($path) ?: 0) < 1) {
            self::remove($reference);
            throw new RuntimeException('Falha ao gravar a imagem.');
        }

        return $reference;
    }

    public static function remove(?string $reference): void
    {
        $path = self::path($reference);
        if ($path !== null && !@unlink($path)) {
            error_log('NutriUp: não foi possível remover uma miniatura de perfil.');
        }
    }
}
