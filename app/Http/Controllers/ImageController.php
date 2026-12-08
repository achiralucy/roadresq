<?php

namespace App\Http\Controllers;

use App\Models\ReportImage;
use Illuminate\Support\Facades\Storage;

class ImageController extends Controller
{
    /** Foto tidak disajikan langsung oleh nginx, supaya foto laporan yang belum lolos verifikasi tidak bocor. */
    public function show(ReportImage $image)
    {
        $report = $image->report;
        $user = auth()->user();

        $allowed = $report->isPublished()
            || ($user && $user->id === $report->reporter_id)
            || ($user && $user->hasRole('dinas', 'admin'))
            || ($user && $user->hasRole('pengawas') && $report->isAssignedTo($user->id));

        abort_unless($allowed, 404);

        return Storage::disk('photos')->response($image->file_path, null, [
            'Content-Type' => $image->mime_type,
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }
}
