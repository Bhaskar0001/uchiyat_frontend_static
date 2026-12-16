<?php
declare(strict_types=1);

final class MediaService
{
    private const MAX_BYTES = 5242880; // 5 MB
    private const MAX_WIDTH = 4096;
    private const MAX_HEIGHT = 4096;
    private const ALLOWED_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    public static function uploadImage(PDO $pdo, array $file, array $meta = []): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'Upload failed with error code ' . (int) ($file['error'] ?? -1) . '.'];
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');
        if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
            return ['ok' => false, 'error' => 'Invalid uploaded file.'];
        }

        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0 || $size > self::MAX_BYTES) {
            return ['ok' => false, 'error' => 'File must be between 1 byte and 5 MB.'];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file($tmpPath);
        if (!isset(self::ALLOWED_MIMES[$mime])) {
            return ['ok' => false, 'error' => 'Only JPEG, PNG, and WebP images are permitted.'];
        }

        $imgInfo = @getimagesize($tmpPath);
        if ($imgInfo === false) {
            return ['ok' => false, 'error' => 'File is not a valid decodable image.'];
        }

        $width = (int) $imgInfo[0];
        $height = (int) $imgInfo[1];
        if ($width < 10 || $height < 10 || $width > self::MAX_WIDTH || $height > self::MAX_HEIGHT) {
            return ['ok' => false, 'error' => 'Image dimensions must be between 10x10 and 4096x4096 pixels.'];
        }

        $ext = self::ALLOWED_MIMES[$mime];
        $subDir = date('Y/m');
        $targetDir = APP_ROOT . '/uploads/' . $subDir;
        $thumbDir = APP_ROOT . '/uploads/thumbs/' . $subDir;
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        if (!is_dir($thumbDir)) {
            mkdir($thumbDir, 0755, true);
        }

        $randomName = bin2hex(random_bytes(16)) . '.' . $ext;
        $relativePath = $subDir . '/' . $randomName;
        $destPath = APP_ROOT . '/uploads/' . $relativePath;

        if (!move_uploaded_file($tmpPath, $destPath)) {
            return ['ok' => false, 'error' => 'Could not save uploaded file.'];
        }

        $thumbRel = null;
        $webpRel = null;
        if (extension_loaded('gd')) {
            $thumbRel = self::createThumbnailGd($destPath, $thumbDir, $randomName, $mime, $subDir);
            if ($mime !== 'image/webp' && function_exists('imagewebp')) {
                $webpRel = self::createWebpGd($destPath, $targetDir, pathinfo($randomName, PATHINFO_FILENAME) . '.webp', $mime, $subDir);
            }
        }

        $origName = Validator::sanitizeText((string) ($file['name'] ?? $randomName), 200);
        $altText = Validator::sanitizeText((string) ($meta['alt_text'] ?? ''), 255);
        $caption = Validator::sanitizeText((string) ($meta['caption'] ?? ''), 500);
        $category = Validator::sanitizeText((string) ($meta['category'] ?? 'general'), 80);
        $isOwnerVerified = !empty($meta['is_owner_verified']) ? 1 : 0;

        $stmt = $pdo->prepare(
            'INSERT INTO media (filename, original_name, file_path, thumbnail_path, webp_path, mime_type, file_size, width, height, alt_text, caption, category, is_owner_verified)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $randomName,
            $origName,
            $relativePath,
            $thumbRel,
            $webpRel,
            $mime,
            $size,
            $width,
            $height,
            $altText,
            $caption,
            $category ?: 'general',
            $isOwnerVerified,
        ]);

        return ['ok' => true, 'id' => (int) $pdo->lastInsertId(), 'file_path' => $relativePath];
    }

    private static function createImageFromMime(string $path, string $mime)
    {
        return match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($path),
            'image/png' => @imagecreatefrompng($path),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
            default => false,
        };
    }

    private static function createThumbnailGd(string $srcPath, string $thumbDir, string $filename, string $mime, string $subDir): ?string
    {
        $src = self::createImageFromMime($srcPath, $mime);
        if (!$src) {
            return null;
        }
        $w = imagesx($src);
        $h = imagesy($src);
        $maxW = 600;
        if ($w <= $maxW) {
            imagedestroy($src);
            return null;
        }
        $newW = $maxW;
        $newH = (int) round(($h / $w) * $newW);
        $dst = imagecreatetruecolor($newW, $newH);
        if ($mime === 'image/png' || $mime === 'image/webp') {
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
        }
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $w, $h);
        $thumbPath = $thumbDir . '/' . $filename;
        $saved = match ($mime) {
            'image/jpeg' => imagejpeg($dst, $thumbPath, 82),
            'image/png' => imagepng($dst, $thumbPath, 6),
            'image/webp' => function_exists('imagewebp') ? imagewebp($dst, $thumbPath, 82) : false,
            default => false,
        };
        imagedestroy($src);
        imagedestroy($dst);
        return $saved ? 'thumbs/' . $subDir . '/' . $filename : null;
    }

    private static function createWebpGd(string $srcPath, string $targetDir, string $webpName, string $mime, string $subDir): ?string
    {
        $src = self::createImageFromMime($srcPath, $mime);
        if (!$src) {
            return null;
        }
        if ($mime === 'image/png') {
            imagepalettetotruecolor($src);
            imagealphablending($src, true);
            imagesavealpha($src, true);
        }
        $webpPath = $targetDir . '/' . $webpName;
        $ok = @imagewebp($src, $webpPath, 82);
        imagedestroy($src);
        return $ok ? $subDir . '/' . $webpName : null;
    }

    public static function deleteMedia(PDO $pdo, int $mediaId): bool
    {
        $stmt = $pdo->prepare('SELECT file_path, thumbnail_path, webp_path FROM media WHERE id = ? LIMIT 1');
        $stmt->execute([$mediaId]);
        $row = $stmt->fetch();
        if (!$row) {
            return false;
        }
        foreach (['file_path', 'thumbnail_path', 'webp_path'] as $col) {
            if (!empty($row[$col])) {
                $full = APP_ROOT . '/uploads/' . ltrim((string) $row[$col], '/');
                if (is_file($full)) {
                    @unlink($full);
                }
            }
        }
        $del = $pdo->prepare('DELETE FROM media WHERE id = ?');
        return $del->execute([$mediaId]);
    }
}
