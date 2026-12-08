<?php

namespace App\Services;

use App\Models\Report;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ReportImageService
{
    /** Simpan foto ke disk "photos" (volume Docker), bukan ke folder public. */
    public function store(Report $report, UploadedFile $file, string $type, int $uploaderId): void
    {
        $mime = $file->getMimeType(); // dicek dari isi file, bukan ekstensi
        $ext = $mime === 'image/webp' ? 'webp' : 'jpg';
        $path = $file->storeAs("reports/{$report->id}/{$type}", uniqid('', true).'.'.$ext, 'photos');

        $report->images()->create([
            'uploaded_by' => $uploaderId,
            'file_path' => $path,
            'image_type' => $type,
            'mime_type' => $mime,
            'file_size' => $file->getSize(),
            'uploaded_at' => now(),
        ]);
    }
}
