<?php

namespace App\Http\Controllers;

use App\Models\InfrastructureCategory;
use App\Models\Report;
use App\Models\SystemConfiguration;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $stats = [
            'total' => Report::published()->count(),
            'penanganan' => Report::published()->where('status', 'dalam_penanganan')->count(),
            'selesai' => Report::published()->where('status', 'selesai')->count(),
        ];
        $latest = Report::published()->with('infrastructureCategory')->latest()->take(6)->get();

        return view('public.home', [
            'stats' => $stats,
            'latest' => $latest,
            'region' => SystemConfiguration::get('region_name'),
        ]);
    }

    public function index(Request $request)
    {
        // hanya laporan yang sudah diverifikasi dan tidak diarsipkan
        $filters = $request->only(['q', 'status', 'category']);
        if (isset($filters['status']) && ! in_array($filters['status'], Report::PUBLIC_STATUSES, true)) {
            unset($filters['status']);
        }

        $reports = Report::published()
            ->with(['infrastructureCategory', 'damageCategory'])
            ->filter($filters)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('public.index', [
            'reports' => $reports,
            'categories' => InfrastructureCategory::orderBy('name')->get(),
        ]);
    }

    public function show(Report $report)
    {
        abort_unless($report->isPublished(), 404);

        // relasi yang di-load hanya data publik, data pelapor dan catatan internal tidak dikirim ke view
        $report->load(['infrastructureCategory', 'damageCategory', 'initialImages', 'completionImages']);
        $timeline = $report->statusHistories()->where('is_internal', false)
            ->get(['old_status', 'new_status', 'created_at']);

        return view('public.show', compact('report', 'timeline'));
    }
}
