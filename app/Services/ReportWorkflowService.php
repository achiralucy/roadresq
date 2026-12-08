<?php

namespace App\Services;

use App\Models\Report;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReportWorkflowService
{
    public function __construct(private NotificationService $notifier) {}

    /**
     * Ubah status laporan + simpan histori dalam satu transaksi.
     * Notifikasi dikirim setelah transaksi selesai, jadi email gagal tidak membatalkan perubahan status.
     */
    public function changeStatus(Report $report, string $newStatus, User $actor, ?string $note = null, bool $internalNote = false): Report
    {
        $report = DB::transaction(function () use ($report, $newStatus, $actor, $note, $internalNote) {
            // kunci baris supaya dua pengawas yang klik bersamaan tidak bikin histori dobel
            $fresh = Report::whereKey($report->id)->lockForUpdate()->firstOrFail();
            $old = $fresh->status;

            $allowed = $actor->hasRole('masyarakat')
                ? ($old === 'menunggu_verifikasi' && $newStatus === 'dibatalkan')
                : in_array($newStatus, $fresh->allowedNextStatuses(), true);

            if (! $allowed) {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status dari '.Report::STATUSES[$old].' ke '.(Report::STATUSES[$newStatus] ?? $newStatus).' tidak diizinkan.',
                ]);
            }

            if ($newStatus === 'selesai' && ! $fresh->completionImages()->exists()) {
                throw ValidationException::withMessages([
                    'status' => 'Unggah minimal 1 foto penyelesaian sebelum menandai laporan Selesai.',
                ]);
            }

            $fresh->status = $newStatus;
            if ($newStatus === 'diverifikasi') {
                $fresh->verified_at = now();
            }
            $fresh->save();

            $fresh->statusHistories()->create([
                'actor_id' => $actor->id,
                'old_status' => $old,
                'new_status' => $newStatus,
                'note' => $note,
                'is_internal' => $internalNote,
            ]);

            return $fresh;
        });

        $this->notifier->statusChanged($report);

        return $report;
    }
}
