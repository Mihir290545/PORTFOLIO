<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Secure file upload validation and storage for PDF resumes and images.
 */
final class UploadService
{
    public function uploadPdf(array $file, string $targetDir, int $maxBytes = 5242880): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'Please select a valid PDF file to upload.'];
        }

        if (($file['size'] ?? 0) <= 0 || ($file['size'] ?? 0) > $maxBytes) {
            return ['ok' => false, 'error' => 'Resume PDF must be under 5 MB.'];
        }

        $originalName = basename((string) ($file['name'] ?? 'resume.pdf'));
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if ($ext !== 'pdf') {
            return ['ok' => false, 'error' => 'Only .pdf files are allowed for resumes.'];
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');
        if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
            return ['ok' => false, 'error' => 'Invalid upload source.'];
        }

        $mime = $this->detectMime($tmpPath);
        if ($mime !== 'application/pdf') {
            return ['ok' => false, 'error' => 'Uploaded file is not a valid PDF document.'];
        }

        // Verify %PDF header signature
        $handle = @fopen($tmpPath, 'rb');
        $header = $handle ? fread($handle, 5) : '';
        if ($handle) {
            fclose($handle);
        }
        if ($header !== '%PDF-') {
            return ['ok' => false, 'error' => 'File signature does not match a valid PDF.'];
        }

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0750, true);
        }

        $storedName = 'resume_' . date('Ymd_His') . '_' . bin2hex(random_bytes(8)) . '.pdf';
        $destPath = rtrim($targetDir, '/\\') . DIRECTORY_SEPARATOR . $storedName;

        if (!move_uploaded_file($tmpPath, $destPath)) {
            return ['ok' => false, 'error' => 'Failed to store uploaded resume.'];
        }

        return [
            'ok' => true,
            'original_filename' => $originalName,
            'stored_filename' => $storedName,
            'mime_type' => $mime,
            'file_size' => (int) $file['size'],
        ];
    }

    public function uploadImage(array $file, string $targetDir, int $maxBytes = 3145728): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'Please select a valid image file.'];
        }

        if (($file['size'] ?? 0) <= 0 || ($file['size'] ?? 0) > $maxBytes) {
            return ['ok' => false, 'error' => 'Image file must be under 3 MB.'];
        }

        $originalName = basename((string) ($file['name'] ?? 'image.png'));
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($ext, $allowedExt, true)) {
            return ['ok' => false, 'error' => 'Only JPG, PNG, and WEBP images are allowed.'];
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');
        if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
            return ['ok' => false, 'error' => 'Invalid upload source.'];
        }

        $mime = $this->detectMime($tmpPath);
        $allowedMimes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        if (!isset($allowedMimes[$mime])) {
            return ['ok' => false, 'error' => 'Invalid image MIME type detected.'];
        }

        if (@getimagesize($tmpPath) === false) {
            return ['ok' => false, 'error' => 'Uploaded file is not a valid image.'];
        }

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $storedName = 'img_' . date('Ymd_His') . '_' . bin2hex(random_bytes(8)) . '.' . $allowedMimes[$mime];
        $destPath = rtrim($targetDir, '/\\') . DIRECTORY_SEPARATOR . $storedName;

        if (!move_uploaded_file($tmpPath, $destPath)) {
            return ['ok' => false, 'error' => 'Failed to save uploaded image.'];
        }

        return [
            'ok' => true,
            'original_filename' => $originalName,
            'stored_filename' => $storedName,
            'mime_type' => $mime,
            'file_size' => (int) $file['size'],
        ];
    }

    private function detectMime(string $path): string
    {
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo !== false) {
                $mime = (string) finfo_file($finfo, $path);
                finfo_close($finfo);
                return $mime;
            }
        }
        return '';
    }
}
