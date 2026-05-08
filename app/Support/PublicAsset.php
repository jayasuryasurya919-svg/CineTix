<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PublicAsset
{
    public static function url(?string $path, ?string $fallback = null): ?string
    {
        if (empty($path)) {
            return $fallback;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        $normalizedPath = ltrim(str_replace('\\', '/', $path), '/');

        if (Str::startsWith($normalizedPath, ['images/', 'videos/'])) {
            return asset($normalizedPath);
        }

        if (Str::startsWith($normalizedPath, 'storage/')) {
            return asset($normalizedPath);
        }

        if (Str::startsWith($normalizedPath, 'uploads/')) {
            if (Storage::disk('public')->exists($normalizedPath)) {
                return Storage::disk('public')->url($normalizedPath);
            }

            if (is_file(public_path($normalizedPath))) {
                return asset($normalizedPath);
            }
        }

        return Storage::disk('public')->url($normalizedPath);
    }

    public static function storeUploadedFile(UploadedFile $file, string $directory): string
    {
        $normalizedDirectory = trim(str_replace('\\', '/', $directory), '/');
        $extension = $file->getClientOriginalExtension() ?: $file->extension() ?: 'bin';
        $filename = Str::uuid()->toString() . '.' . strtolower($extension);

        Storage::disk('public')->putFileAs($normalizedDirectory, $file, $filename);

        return $normalizedDirectory . '/' . $filename;
    }

    public static function delete(?string $path): void
    {
        if (empty($path) || Str::startsWith($path, ['http://', 'https://'])) {
            return;
        }

        $normalizedPath = ltrim(str_replace('\\', '/', $path), '/');

        if (Str::startsWith($normalizedPath, ['images/', 'videos/'])) {
            $publicPath = public_path($normalizedPath);
            if (is_file($publicPath)) {
                @unlink($publicPath);
            }
        }

        if (Str::startsWith($normalizedPath, 'storage/')) {
            $normalizedPath = ltrim(Str::after($normalizedPath, 'storage/'), '/');
        }

        Storage::disk('public')->delete($normalizedPath);

        $legacyPublicPath = public_path($normalizedPath);
        if (is_file($legacyPublicPath)) {
            @unlink($legacyPublicPath);
        }
    }
}
