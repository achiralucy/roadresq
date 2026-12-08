<?php

namespace App\Http\Controllers\Citizen;

use App\Http\Controllers\Controller;
use App\Models\DamageCategory;
use App\Models\InfrastructureCategory;
use App\Models\Report;
use App\Services\ReportImageService;
use App\Services\ReportWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $reports = Report::where('reporter_id', $request->user()->id)
            ->notArchived()
            ->with('infrastructureCategory')
            ->filter($request->only(['q', 'status']))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('citizen.index', compact('reports'));
    }

    public function create()
    {
        $categories = InfrastructureCategory::active()
            ->with(['damageCategories' => fn ($q) => $q->active()->orderBy('name')])
            ->orderBy('name')->get();

        return view('citizen.create', compact('categories'));
    }

    public function store(Request $request, ReportImageService $images)
    {
        $data = $request->validate([
            'infrastructure_category_id' => ['required', Rule::exists('infrastructure_categories', 'id')->where('is_active', true)],
            'damage_category_id' => ['required', Rule::exists('damage_categories', 'id')->where('is_active', true)
                ->where('infrastructure_category_id', $request->input('infrastructure_category_id'))],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:3000'],
            'urgency' => ['required', Rule::in(array_keys(Report::URGENCIES))],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'address' => ['nullable', 'string', 'max:255'],
            'photos' => ['required', 'array', 'min:1', 'max:'.Report::MAX_INITIAL_PHOTOS],
            'photos.*' => ['file', 'mimetypes:image/jpeg,image/webp', 'max:'.config('roadresq.max_photo_kb')],
        ], [
            'damage_category_id.exists' => 'Jenis kerusakan tidak sesuai dengan kategori infrastruktur yang dipilih.',
            'photos.required' => 'Minimal unggah 1 foto kerusakan.',
            'photos.max' => 'Foto awal maksimal '.Report::MAX_INITIAL_PHOTOS.' buah.',
            'photos.*.mimetypes' => 'Foto harus berformat JPEG atau WebP.',
            'photos.*.max' => 'Ukuran setiap foto maksimal 1 MB.',
        ]);

        $report = DB::transaction(function () use ($data, $request, $images) {
            $report = Report::create(collect($data)->except('photos')->all() + [
                'code' => 'TMP-'.uniqid(),
                'reporter_id' => $request->user()->id,
                'status' => 'menunggu_verifikasi',
            ]);
            $report->update(['code' => 'RRQ-'.now()->format('Ymd').'-'.str_pad($report->id, 4, '0', STR_PAD_LEFT)]);

            foreach ($request->file('photos') as $photo) {
                $images->store($report, $photo, 'initial', $request->user()->id);
            }

            $report->statusHistories()->create([
                'actor_id' => $request->user()->id,
                'old_status' => null,
                'new_status' => 'menunggu_verifikasi',
                'note' => 'Laporan dibuat oleh pelapor.',
            ]);

            return $report;
        });

        return redirect()->route('citizen.reports.show', $report)
            ->with('success', "Laporan {$report->code} berhasil dikirim dan sedang menunggu verifikasi.");
    }

    public function show(Request $request, Report $report)
    {
        // pelapor hanya bisa melihat laporan miliknya sendiri
        abort_unless($report->reporter_id === $request->user()->id && $report->archived_at === null, 404);

        $report->load(['infrastructureCategory', 'damageCategory', 'initialImages', 'completionImages', 'priorityHistories']);
        // catatan internal pengawas tidak ditampilkan ke pelapor
        $timeline = $report->statusHistories()->get()->map(function ($h) {
            if ($h->is_internal) {
                $h->note = null;
            }

            return $h;
        });

        return view('citizen.show', compact('report', 'timeline'));
    }

    public function cancel(Request $request, Report $report, ReportWorkflowService $workflow)
    {
        abort_unless($report->reporter_id === $request->user()->id && $report->archived_at === null, 404);

        $request->validate(['reason' => ['nullable', 'string', 'max:500']]);
        $workflow->changeStatus($report, 'dibatalkan', $request->user(), $request->input('reason') ?: 'Dibatalkan oleh pelapor.');

        return back()->with('success', 'Laporan berhasil dibatalkan.');
    }
}
