<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StorageService
{
    public function uploadProductPhoto(UploadedFile $file): string
    {
        $filename = 'products/' . Str::uuid() . '.' . $file->getClientOriginalExtension();
        Storage::disk('public')->put($filename, file_get_contents($file));
        return Storage::disk('public')->url($filename);
    }

    public function uploadPrescriptionImage(UploadedFile $file, int $userId): string
    {
        $filename = "prescriptions/{$userId}/" . Str::uuid() . '.' . $file->getClientOriginalExtension();
        Storage::disk('public')->put($filename, file_get_contents($file));
        return Storage::disk('public')->url($filename);
    }

    public function uploadDeliveryPhoto(UploadedFile $file, int $deliveryId): string
    {
        $filename = "deliveries/{$deliveryId}/" . Str::uuid() . '.' . $file->getClientOriginalExtension();
        Storage::disk('public')->put($filename, file_get_contents($file));
        return Storage::disk('public')->url($filename);
    }

    public function delete(string $url): void
    {
        $path = str_replace(Storage::disk('public')->url(''), '', $url);
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
