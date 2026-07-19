<?php
/**
 * Image Upload Helper
 * Grocery Store Management System
 */

namespace Helpers;

class Upload {
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];
    private const MAX_FILE_SIZE = 5 * 1024 * 1024; // 5MB

    public static function uploadProductImage(array $file, string $targetDir): array {
        if (!isset($file['error']) || is_array($file['error'])) {
            return ['success' => false, 'message' => 'Invalid parameters.'];
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'File upload error code: ' . $file['error']];
        }

        if ($file['size'] > self::MAX_FILE_SIZE) {
            return ['success' => false, 'message' => 'File size exceeds maximum limit of 5MB.'];
        }

        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($fileExt, self::ALLOWED_EXTENSIONS, true)) {
            return ['success' => false, 'message' => 'Invalid file extension. Allowed: jpg, jpeg, png, webp.'];
        }

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $newFileName = 'prod_' . uniqid('', true) . '.' . $fileExt;
        $destination = rtrim($targetDir, '/\\') . DIRECTORY_SEPARATOR . $newFileName;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return [
                'success' => true,
                'fileName' => $newFileName,
                'filePath' => $destination
            ];
        }

        return ['success' => false, 'message' => 'Failed to move uploaded file.'];
    }
}
