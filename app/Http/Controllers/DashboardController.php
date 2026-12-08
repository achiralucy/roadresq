<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ReportAssignment;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        return match ($user->role) {
            'masyarakat' => $this->citizen($user),
            'pengawas' => $this->supervisor($user),
            'dinas' => $this->dinas(),
            'admin' => redirect()->route('admin.aggregate'),
        };
    }

    private function countByStatus($query): array
    {
        $rows = (clone $query)->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return collect(Report::STATUSES)->mapWithKeys(fn ($label, $key) => [$key => (int) ($rows[$key] ?? 0)])->all();
    }

    private function citizen(User $user)
    {
        $base = Report::where('reporter_id', $user->id)->notArchived();

        return view('dashboard.citizen', [
            'counts' => $this->countByStatus($base),
            'latest' => (clone $base)->latest()->take(5)->get(),
            'unread' => $user->appNotifications()->whereNull('read_at')->count(),
        ]);
    }

    private function supervisor(User $user)
    {
        $base = Report::notArchived()->assignedTo($user->id);

        return view('dashboard.supervisor', [
            'counts' => $this->countByStatus($base),
            'latest' => (clone $base)->with('infrastructureCategory')->latest()->take(8)->get(),
        ]);
    }

    private function dinas()
    {
        $base = Report::notArchived();
        $unassigned = (clone $base)->whereIn('status', ['menunggu_verifikasi', 'diverifikasi', 'dalam_penanganan'])
            ->whereDoesntHave('activeAssignments')->count();

        $supervisors = User::where('role', 'pengawas')->where('is_active', true)
            ->withCount(['activeAssignments as beban' => fn ($q) => $q->whereHas('report', fn ($r) => $r->whereNull('archived_at')
                ->whereIn('status', ['menunggu_verifikasi', 'diverifikasi', 'dalam_penanganan']))])
            ->orderBy('name')->get();

        return view('dashboard.dinas', [
            'counts' => $this->countByStatus($base),
            'unassigned' => $unassigned,
            'supervisors' => $supervisors,
            'recentAssignments' => ReportAssignment::with(['report', 'supervisor', 'assignedBy'])->latest('assigned_at')->take(8)->get(),
        ]);
    }
}
