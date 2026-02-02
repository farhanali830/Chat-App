<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class FileService
{
    /**
     * Upload chat file
     */
    public function uploadChatFile(UploadedFile $file, int $chatId, int $userId): array
    {
        // Validate file
        $maxSize = 10 * 1024 * 1024; // 10MB
        $allowedMimes = [
            // Images
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/webp',
            'image/svg+xml',
            // Documents
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            // Text
            'text/plain',
            'text/csv',
            // Archives
            'application/zip',
            'application/x-rar-compressed',
            'application/x-7z-compressed'
        ];

        if ($file->getSize() > $maxSize) {
            throw new \Exception('File size must be less than 10MB');
        }

        if (!in_array($file->getMimeType(), $allowedMimes)) {
            throw new \Exception('File type not allowed');
        }

        // Generate filename
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();
        $filename = $originalName . '_' . time() . '.' . $extension;

        // Create directory if not exists
        $directory = "chat_files/{$chatId}";
        Storage::disk('public')->makeDirectory($directory);

        // Store file
        $path = $file->storeAs($directory, $filename, 'public');

        // Generate public URL
        $url = Storage::disk('public')->url($path);

        return [
            'path' => $path,
            'url' => $url,
            'name' => $file->getClientOriginalName(),
            'size' => $file->getSize(),
            'type' => $this->getFileType($file->getMimeType())
        ];
    }

    /**
     * Upload profile image
     */
    public function uploadProfileImage(UploadedFile $image, int $userId): array
    {
        // Validate image
        $maxSize = 2 * 1024 * 1024; // 2MB
        $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

        if ($image->getSize() > $maxSize) {
            throw new \Exception('Image size must be less than 2MB');
        }

        if (!in_array($image->getMimeType(), $allowedMimes)) {
            throw new \Exception('Invalid image format. Allowed: JPEG, PNG, GIF, WebP');
        }

        // Generate filename
        $filename = 'profile_' . $userId . '_' . time() . '.jpg';

        // Resize and optimize image
        $img = Image::make($image);
        $img->resize(300, 300, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        })->encode('jpg', 80);

        // Store image
        Storage::disk('public')->put("profile_images/{$filename}", $img);

        $url = Storage::disk('public')->url("profile_images/{$filename}");

        return [
            'path' => "profile_images/{$filename}",
            'url' => $url,
            'name' => $filename
        ];
    }

    /**
     * Delete file
     */
    public function deleteFile(string $path): bool
    {
        return Storage::disk('public')->delete($path);
    }

    /**
     * Get file type based on MIME type
     */
    private function getFileType(string $mimeType): string
    {
        if (str_starts_with($mimeType, 'image/')) {
            return 'image';
        } elseif (str_starts_with($mimeType, 'application/pdf')) {
            return 'pdf';
        } elseif (
            str_starts_with($mimeType, 'application/msword') ||
            str_starts_with($mimeType, 'application/vnd.openxmlformats')
        ) {
            return 'document';
        } elseif (str_starts_with($mimeType, 'text/')) {
            return 'text';
        } elseif (
            str_starts_with($mimeType, 'application/zip') ||
            str_starts_with($mimeType, 'application/x-rar') ||
            str_starts_with($mimeType, 'application/x-7z')
        ) {
            return 'archive';
        } else {
            return 'file';
        }
    }
}
