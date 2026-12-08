<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\EmailNotificationLog;
use App\Models\Report;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Throwable;

class NotificationService
{
    /** Notifikasi ke pelapor saat status berubah: dalam aplikasi + email. */
    public function statusChanged(Report $report): void
    {
        $reporter = $report->reporter;
        $title = "Status laporan {$report->code} berubah";
        $message = "Laporan \"{$report->title}\" sekarang berstatus {$report->statusLabel()}.";

        AppNotification::create([
            'user_id' => $reporter->id,
            'report_id' => $report->id,
            'type' => 'status_changed',
            'title' => $title,
            'message' => $message,
        ]);

        $body = "Halo {$reporter->name},\n\n{$message}\n\nSilakan buka RoadResQ Web untuk melihat riwayat laporan Anda.\n\nSalam,\nRoadResQ Web";
        $this->sendEmail($reporter, $report, 'status_changed', $title, $body);
    }

    /** Email ke Pengawas Lapangan saat mendapat penugasan baru. */
    public function assignmentCreated(Report $report, User $supervisor): void
    {
        $title = "Penugasan baru: laporan {$report->code}";
        $body = "Halo {$supervisor->name},\n\nAnda ditugaskan untuk menangani laporan {$report->code} - \"{$report->title}\""
            ." (kategori {$report->infrastructureCategory->name}).\n\nSilakan login ke RoadResQ Web untuk melihat detailnya.\n\nSalam,\nRoadResQ Web";

        $this->sendEmail($supervisor, $report, 'assignment_created', $title, $body);
    }

    /**
     * Kirim email dan catat hasilnya. Kalau gagal, error hanya dicatat
     * supaya perubahan status/penugasan tetap tersimpan (NFR-16).
     */
    public function sendEmail(User $to, ?Report $report, string $event, string $subject, string $body): EmailNotificationLog
    {
        try {
            Mail::raw($body, fn ($m) => $m->to($to->email, $to->name)->subject($subject));
            $status = 'sent';
            $error = null;
        } catch (Throwable $e) {
            $status = 'failed';
            $error = mb_substr($e->getMessage(), 0, 500);
            report($e);
        }

        return EmailNotificationLog::create([
            'user_id' => $to->id,
            'report_id' => $report?->id,
            'event_type' => $event,
            'delivery_status' => $status,
            'error_message' => $error,
            'sent_at' => now(),
        ]);
    }
}
