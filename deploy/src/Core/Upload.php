<?php

namespace App\Core;

/**
 * Secure file upload handling
 */
class Upload
{
    private array $allowedMimes;
    private array $allowedExtensions;
    private int $maxSize;
    private string $uploadPath;

    public function __construct()
    {
        $this->allowedMimes = explode(',', $_ENV['UPLOAD_ALLOWED_MIMES'] ?? 'image/jpeg,image/png,image/webp');
        $this->allowedExtensions = explode(',', $_ENV['UPLOAD_ALLOWED_EXTENSIONS'] ?? 'jpg,jpeg,png,webp');
        $this->maxSize = (int)($_ENV['UPLOAD_MAX_SIZE'] ?? 5242880);
        $this->uploadPath = BASE_PATH . '/' . ($_ENV['UPLOAD_PATH'] ?? 'public/uploads');

        // Ensure upload directory exists
        if (!is_dir($this->uploadPath)) {
            mkdir($this->uploadPath, 0755, true);
        }
    }

    /**
     * Upload a single file
     */
    public function upload(string $fieldName, string $prefix = ''): array
    {
        if (!isset($_FILES[$fieldName])) {
            return ['success' => false, 'error' => __('No file uploaded')];
        }

        $file = $_FILES[$fieldName];

        // Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'error' => $this->getUploadErrorMessage($file['error'])];
        }

        // Validate file size
        if ($file['size'] > $this->maxSize) {
            return ['success' => false, 'error' => __('File size exceeds maximum allowed size of :max KB', ['max' => $this->maxSize / 1024])];
        }

        // Validate MIME type using finfo (more secure than $_FILES['type'])
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, $this->allowedMimes, true)) {
            return ['success' => false, 'error' => __('Invalid file type. Allowed types: :types', ['types' => implode(', ', $this->allowedMimes)])];
        }

        // Validate extension
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, $this->allowedExtensions, true)) {
            return ['success' => false, 'error' => __('Invalid file extension. Allowed extensions: :exts', ['exts' => implode(', ', $this->allowedExtensions)])];
        }

        // Generate secure random filename
        $filename = $this->generateSecureFilename($extension, $prefix);

        // Full destination path
        $destination = $this->uploadPath . '/' . $filename;

        // Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            return ['success' => false, 'error' => __('Failed to move uploaded file')];
        }

        // Set secure permissions (readable by web server, not executable)
        chmod($destination, 0644);

        return [
            'success' => true,
            'filename' => $filename,
            'original_name' => $file['name'],
            'mime_type' => $mimeType,
            'size' => $file['size'],
            'path' => $destination,
        ];
    }

    /**
     * Upload multiple files
     */
    public function uploadMultiple(string $fieldName, string $prefix = ''): array
    {
        if (!isset($_FILES[$fieldName])) {
            return ['success' => false, 'error' => __('No files uploaded')];
        }

        $files = $_FILES[$fieldName];
        $results = [];
        $errors = [];

        // Handle multiple files array structure
        $fileCount = count($files['name']);
        for ($i = 0; $i < $fileCount; $i++) {
            $file = [
                'name' => $files['name'][$i],
                'type' => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error' => $files['error'][$i],
                'size' => $files['size'][$i],
            ];

            // Create a temporary $_FILES entry for single upload
            $_FILES['temp_upload'] = $file;
            $result = $this->upload('temp_upload', $prefix);
            unset($_FILES['temp_upload']);

            if ($result['success']) {
                $results[] = $result;
            } else {
                $errors[] = $result['error'];
            }
        }

        if (empty($results)) {
            return ['success' => false, 'error' => implode('; ', $errors)];
        }

        return [
            'success' => true,
            'files' => $results,
            'errors' => $errors,
        ];
    }

    /**
     * Delete a file
     */
    public function delete(string $filename): bool
    {
        $filepath = $this->uploadPath . '/' . $filename;
        if (file_exists($filepath)) {
            return unlink($filepath);
        }
        return false;
    }

    /**
     * Get file info
     */
    public function getInfo(string $filename): ?array
    {
        $filepath = $this->uploadPath . '/' . $filename;
        if (!file_exists($filepath)) {
            return null;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $filepath);
        finfo_close($finfo);

        return [
            'filename' => $filename,
            'path' => $filepath,
            'size' => filesize($filepath),
            'mime_type' => $mimeType,
            'extension' => strtolower(pathinfo($filename, PATHINFO_EXTENSION)),
        ];
    }

    /**
     * Generate secure random filename
     */
    private function generateSecureFilename(string $extension, string $prefix = ''): string
    {
        $random = bin2hex(random_bytes(16));
        $timestamp = time();
        $prefix = $prefix ? $prefix . '_' : '';

        return $prefix . $timestamp . '_' . $random . '.' . $extension;
    }

    /**
     * Get upload error message
     */
    private function getUploadErrorMessage(int $errorCode): string
    {
        return match ($errorCode) {
            UPLOAD_ERR_INI_SIZE => __('The uploaded file exceeds the upload_max_filesize directive in php.ini'),
            UPLOAD_ERR_FORM_SIZE => __('The uploaded file exceeds the MAX_FILE_SIZE directive in the HTML form'),
            UPLOAD_ERR_PARTIAL => __('The uploaded file was only partially uploaded'),
            UPLOAD_ERR_NO_FILE => __('No file was uploaded'),
            UPLOAD_ERR_NO_TMP_DIR => __('Missing a temporary folder'),
            UPLOAD_ERR_CANT_WRITE => __('Failed to write file to disk'),
            UPLOAD_ERR_EXTENSION => __('A PHP extension stopped the file upload'),
            default => __('Unknown upload error'),
        };
    }

    /**
     * Get allowed MIME types
     */
    public function getAllowedMimes(): array
    {
        return $this->allowedMimes;
    }

    /**
     * Get allowed extensions
     */
    public function getAllowedExtensions(): array
    {
        return $this->allowedExtensions;
    }

    /**
     * Get max file size in bytes
     */
    public function getMaxSize(): int
    {
        return $this->maxSize;
    }

    /**
     * Get upload path
     */
    public function getUploadPath(): string
    {
        return $this->uploadPath;
    }
}