<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InfrastructureCategory;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArchiveController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->input('tab', 'aktif');
        $reports = Report::with('infrastructureCategory')
            ->when($tab === 'arsip', fn ($q) => $q->whereNotNull('archived_at'), fn ($q) => $q->whereNull('archived_at'))
            ->filter($request->only(['q', 'status', 'category']))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.archive', [
            'reports' => $reports,
            'tab' => $tab,
            'categories' => InfrastructureCategory::orderBy('name')->get(),
        ]);
    }

    /** Detail hanya-baca untuk keperluan arsip. Tidak ada tombol verifikasi/penugasan. */
    public function show(Report $report)
    {
        $report->load(['infrastructureCategory', 'damageCategory', 'statusHistories.actor', 'archiveHistories.actor']);

        return view('admin.report', compact('report'));
    }

    public function archive(Request $request, Report $report)
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']], ['reason.required' => 'Alasan pengarsipan wajib diisi.']);
        abort_if($report->archived_at !== null, 422, 'Laporan sudah diarsipkan.');

        DB::transaction(function () use ($report, $data, $request) {
            $report->update(['archived_at' => now(), 'archived_by' => $request->user()->id]);
            $report->archiveHistories()->create(['actor_id' => $request->user()->id, 'action' => 'archive', 'reason' => $data['reason']]);
        });

        return back()->with('success', "Laporan {$report->code} diarsipkan. Data tetap tersimpan.");
    }

    public function restore(Request $request, Report $report)
    {
        $data = $request->validate(['reason' => ['nullable', 'string', 'max:500']]);
        abort_if($report->archived_at === null, 422, 'Laporan tidak sedang diarsipkan.');

        DB::transaction(function () use ($report, $data, $request) {
            // status operasional terakhir tidak diubah
            $report->update(['archived_at' => null, 'archived_by' => null]);
            $report->archiveHistories()->create(['actor_id' => $request->user()->id, 'action' => 'restore', 'reason' => $data['reason'] ?? null]);
        });

        return back()->with('success', "Laporan {$report->code} dipulihkan dari arsip.");
    }
}
