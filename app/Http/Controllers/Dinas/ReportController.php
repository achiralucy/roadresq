<?php

namespace App\Http\Controllers\Dinas;

use App\Http\Controllers\Controller;
use App\Models\InfrastructureCategory;
use App\Models\Report;
use App\Models\ReportAssignment;
use App\Models\User;
use App\Services\ExportService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['q', 'status', 'urgency', 'category', 'from', 'to']);
        $reports = Report::notArchived()
            ->with(['infrastructureCategory', 'activeAssignments.supervisor'])
            ->filter($filters)
            ->when($request->input('assignment') === 'belum', fn ($q) => $q->whereDoesntHave('activeAssignments'))
            ->when($request->input('assignment') === 'sudah', fn ($q) => $q->whereHas('activeAssignments'))
            ->latest()->paginate(10)->withQueryString();

        return view('dinas.index', [
            'reports' => $reports,
            'categories' => InfrastructureCategory::orderBy('name')->get(),
        ]);
    }

    public function show(Report $report)
    {
        abort_if($report->archived_at !== null, 404);
        $report->load(['reporter', 'infrastructureCategory', 'damageCategory', 'initialImages', 'completionImages',
            'statusHistories.actor', 'priorityHistories.actor', 'assignments.supervisor', 'assignments.assignedBy', 'assignments.endedBy']);

        $activeIds = $report->assignments->whereNull('ended_at')->pluck('field_supervisor_id')->all();
        $supervisors = User::where('role', 'pengawas')->where('is_active', true)->orderBy('name')->get();

        return view('dinas.show', compact('report', 'supervisors', 'activeIds'));
    }

    /** Tetapkan satu atau beberapa Pengawas Lapangan sekaligus (many-to-many lewat report_assignments). */
    public function assign(Request $request, Report $report, NotificationService $notifier)
    {
        abort_if($report->archived_at !== null, 404);
        abort_if(in_array($report->status, ['selesai', 'ditolak', 'dibatalkan'], true), 422, 'Laporan ini sudah ditutup.');

        $data = $request->validate([
            'supervisor_ids' => ['required', 'array', 'min:1'],
            'supervisor_ids.*' => ['integer', Rule::exists('users', 'id')->where('role', 'pengawas')->where('is_active', true)],
            'note' => ['nullable', 'string', 'max:255'],
        ], ['supervisor_ids.required' => 'Pilih minimal satu Pengawas Lapangan.']);

        $newOnes = DB::transaction(function () use ($report, $data, $request) {
            $already = $report->activeAssignments()->pluck('field_supervisor_id')->all();
            $added = [];
            foreach (array_unique($data['supervisor_ids']) as $id) {
                if (in_array((int) $id, $already, true)) {
                    continue; // sudah aktif, tidak perlu dobel
                }
                $report->assignments()->create([
                    'field_supervisor_id' => $id,
                    'assigned_by_dinas_id' => $request->user()->id,
                    'assigned_at' => now(),
                    'assignment_note' => $data['note'] ?? null,
                ]);
                $added[] = (int) $id;
            }

            return $added;
        });

        // email ke setiap pengawas yang baru ditambahkan (setelah data tersimpan)
        foreach (User::whereIn('id', $newOnes)->get() as $supervisor) {
            $notifier->assignmentCreated($report, $supervisor);
        }

        return back()->with('success', count($newOnes).' Pengawas Lapangan berhasil ditugaskan.');
    }

    /** Akhiri penugasan. Baris lama tidak dihapus, cuma diisi ended_at dan ended_by. */
    public function endAssignment(Request $request, ReportAssignment $assignment)
    {
        abort_if($assignment->ended_at !== null, 422, 'Penugasan ini sudah berakhir.');
        $assignment->update(['ended_at' => now(), 'ended_by' => $request->user()->id]);

        return back()->with('success', 'Penugasan '.$assignment->supervisor->name.' diakhiri.');
    }

    public function export(Request $request, string $format, ExportService $export)
    {
        abort_unless(in_array($format, ['pdf', 'xlsx'], true), 404);
        $filters = $request->only(['q', 'status', 'urgency', 'category', 'from', 'to']);
        $reports = Report::notArchived()->with(['infrastructureCategory', 'damageCategory', 'activeAssignments.supervisor'])
            ->filter($filters)->latest()->get();

        return $export->download($format, $reports, $filters, 'Rekap Seluruh Laporan', true);
    }
}
