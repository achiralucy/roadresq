<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailNotificationLog;
use App\Models\InfrastructureCategory;
use App\Models\Report;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class AggregateController extends Controller
{
    /** Rekap agregat tingkat sistem. Hanya angka, tanpa tombol penanganan laporan. */
    public function __invoke(Request $request)
    {
        $byStatus = Report::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $byCategory = InfrastructureCategory::withCount('reports')->orderBy('name')->get();

        $driver = Report::query()->getConnection()->getDriverName();
        $monthExpr = $driver === 'pgsql' ? "to_char(created_at, 'YYYY-MM')" : "strftime('%Y-%m', created_at)";
        $byMonth = Report::selectRaw("{$monthExpr} as bulan, COUNT(*) as total")
            ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->groupBy('bulan')->orderBy('bulan')->pluck('total', 'bulan');

        return view('admin.aggregate', [
            'total' => Report::count(),
            'archived' => Report::whereNotNull('archived_at')->count(),
            'byStatus' => $byStatus,
            'byCategory' => $byCategory,
            'byMonth' => $byMonth,
            'users' => User::selectRaw('role, COUNT(*) as total')->groupBy('role')->pluck('total', 'role'),
            'emailFailed' => EmailNotificationLog::where('delivery_status', 'failed')->count(),
            'emailSent' => EmailNotificationLog::where('delivery_status', 'sent')->count(),
        ]);
    }

    /** Kirim ulang email yang gagal (NFR-16). Log lama ditandai "retried", hasil baru dicatat sebagai log baru. */
    public function retryEmails(NotificationService $notifier)
    {
        $failed = EmailNotificationLog::with(['user', 'report.infrastructureCategory'])->where('delivery_status', 'failed')->get();
        $ok = 0;
        foreach ($failed as $log) {
            if (! $log->report) {
                continue;
            }
            $log->update(['delivery_status' => 'retried']);
            if ($log->event_type === 'assignment_created') {
                $notifier->assignmentCreated($log->report, $log->user);
            } else {
                $r = $log->report;
                $notifier->sendEmail($log->user, $r, 'status_changed', "Status laporan {$r->code} berubah",
                    "Halo {$log->user->name},\n\nLaporan \"{$r->title}\" sekarang berstatus {$r->statusLabel()}.\n\nSalam,\nRoadResQ Web");
            }
            $ok++;
        }

        return back()->with('success', "{$ok} email dicoba kirim ulang. Cek kembali jumlah email gagal.");
    }
}
