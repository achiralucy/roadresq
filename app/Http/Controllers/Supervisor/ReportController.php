<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\InfrastructureCategory;
use App\Models\Report;
use App\Services\ExportService;
use App\Services\ReportImageService;
use App\Services\ReportWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    /** Semua query pengawas lewat sini, jadi batas penugasan dicek di backend, bukan cuma di tampilan. */
    private function scoped(Request $request)
    {
        return Report::notArchived()->assignedTo($request->user()->id);
    }

    private function authorizeAssigned(Request $request, Report $report): void
    {
        abort_unless($report->archived_at === null && $report->isAssignedTo($request->user()->id), 404);
    }

    public function index(Request $request)
    {
        $filters = $request->only(['q', 'status', 'urgency', 'category', 'from', 'to']);
        $reports = $this->scoped($request)->with(['infrastructureCategory', 'damageCategory'])
            ->filter($filters)->latest()->paginate(10)->withQueryString();

        return view('supervisor.index', [
            'reports' => $reports,
            'categories' => InfrastructureCategory::orderBy('name')->get(),
        ]);
    }

    public function show(Request $request, Report $report)
    {
        $this->authorizeAssigned($request, $report);
        $report->load(['reporter', 'infrastructureCategory', 'damageCategory', 'initialImages', 'completionImages',
            'statusHistories.actor', 'priorityHistories.actor', 'activeAssignments.supervisor']);

        return view('supervisor.show', compact('report'));
    }

    public function verify(Request $request, Report $report, ReportWorkflowService $workflow)
    {
        $this->authorizeAssigned($request, $report);
        $data = $request->validate(['note' => ['nullable', 'string', 'max:1000']]);
        $workflow->changeStatus($report, 'diverifikasi', $request->user(), $data['note'] ?? 'Laporan sudah diperiksa dan dinyatakan valid.');

        return back()->with('success', 'Laporan diverifikasi dan sekarang tampil di halaman publik.');
    }

    public function reject(Request $request, Report $report, ReportWorkflowService $workflow)
    {
        $this->authorizeAssigned($request, $report);
        $data = $request->validate(['reason' => ['required', 'string', 'max:1000']], [
            'reason.required' => 'Alasan penolakan wajib diisi.',
        ]);
        $workflow->changeStatus($report, 'ditolak', $request->user(), $data['reason']);

        return back()->with('success', 'Laporan ditolak.');
    }

    public function updateStatus(Request $request, Report $report, ReportWorkflowService $workflow)
    {
        $this->authorizeAssigned($request, $report);
        $data = $request->validate([
            'status' => ['required', Rule::in(['dalam_penanganan', 'selesai'])],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);
        $workflow->changeStatus($report, $data['status'], $request->user(), $data['note'] ?? null);

        return back()->with('success', 'Status laporan diperbarui.');
    }

    /** Catatan perkembangan tanpa ganti status. Bisa ditandai internal. */
    public function addNote(Request $request, Report $report)
    {
        $this->authorizeAssigned($request, $report);
        $data = $request->validate(['note' => ['required', 'string', 'max:1000']]);

        $report->statusHistories()->create([
            'actor_id' => $request->user()->id,
            'old_status' => $report->status,
            'new_status' => $report->status,
            'note' => $data['note'],
            'is_internal' => $request->boolean('is_internal'),
        ]);

        return back()->with('success', 'Catatan perkembangan ditambahkan.');
    }

    public function changeUrgency(Request $request, Report $report)
    {
        $this->authorizeAssigned($request, $report);
        $data = $request->validate([
            'urgency' => ['required', Rule::in(array_keys(Report::URGENCIES))],
            'reason' => ['required', 'string', 'max:1000'],
        ], ['reason.required' => 'Alasan perubahan urgensi wajib diisi.']);

        if ($data['urgency'] === $report->urgency) {
            return back()->withErrors(['urgency' => 'Urgensi baru sama dengan urgensi sekarang.']);
        }
        if (in_array($report->status, ['selesai', 'ditolak', 'dibatalkan'], true)) {
            return back()->withErrors(['urgency' => 'Urgensi tidak bisa diubah pada laporan yang sudah ditutup.']);
        }

        DB::transaction(function () use ($report, $data, $request) {
            $report->priorityHistories()->create([
                'actor_id' => $request->user()->id,
                'old_urgency' => $report->urgency,
                'new_urgency' => $data['urgency'],
                'reason' => $data['reason'],
            ]);
            $report->update(['urgency' => $data['urgency']]);
        });

        return back()->with('success', 'Urgensi laporan diperbarui.');
    }

    public function uploadCompletion(Request $request, Report $report, ReportImageService $images)
    {
        $this->authorizeAssigned($request, $report);
        abort_unless(in_array($report->status, ['diverifikasi', 'dalam_penanganan'], true), 422, 'Foto penyelesaian hanya bisa diunggah saat laporan sedang ditangani.');

        $request->validate([
            'photos' => ['required', 'array', 'min:1', 'max:10'],
            'photos.*' => ['file', 'mimetypes:image/jpeg,image/webp', 'max:'.config('roadresq.max_photo_kb')],
        ], [
            'photos.*.mimetypes' => 'Foto harus berformat JPEG atau WebP.',
            'photos.*.max' => 'Ukuran setiap foto maksimal 1 MB.',
        ]);

        foreach ($request->file('photos') as $photo) {
            $images->store($report, $photo, 'completion', $request->user()->id);
        }

        return back()->with('success', 'Foto penyelesaian berhasil diunggah.');
    }

    public function export(Request $request, string $format, ExportService $export)
    {
        abort_unless(in_array($format, ['pdf', 'xlsx'], true), 404);
        $filters = $request->only(['q', 'status', 'urgency', 'category', 'from', 'to']);
        $reports = $this->scoped($request)->with(['infrastructureCategory', 'damageCategory'])->filter($filters)->latest()->get();

        return $export->download($format, $reports, $filters, 'Laporan yang Ditugaskan kepada '.$request->user()->name);
    }
}
