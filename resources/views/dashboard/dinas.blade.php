@extends('layouts.app', ['title' => 'Dashboard Dinas'])
@section('content')
<h1 class="text-xl font-bold mb-4">Dashboard Koordinasi Penugasan</h1>
<div class="grid grid-cols-2 md:grid-cols-7 gap-3 mb-6">
    <a href="{{ route('dinas.reports.index', ['assignment' => 'belum']) }}" class="card border-orange-300 bg-orange-50"><p class="text-xs text-orange-700">Belum ada pengawas</p><p class="text-2xl font-bold mt-1">{{ $unassigned }}</p></a>
    @foreach(\App\Models\Report::STATUSES as $k => $v)
        @include('partials.stat', ['label' => $v, 'value' => $counts[$k]])
    @endforeach
</div>
<div class="grid lg:grid-cols-2 gap-4">
    <div class="card">
        <h2 class="font-semibold mb-3">Beban Pengawas Lapangan</h2>
        <table class="table"><thead><tr><th>Nama</th><th>Laporan aktif</th></tr></thead><tbody>
            @foreach($supervisors as $s)<tr><td>{{ $s->name }}</td><td>{{ $s->beban }}</td></tr>@endforeach
        </tbody></table>
    </div>
    <div class="card">
        <h2 class="font-semibold mb-3">Penugasan terbaru</h2>
        <table class="table"><thead><tr><th>Laporan</th><th>Pengawas</th><th>Waktu</th></tr></thead><tbody>
            @forelse($recentAssignments as $a)
                <tr><td><a class="text-orange-700" href="{{ route('dinas.reports.show', $a->report_id) }}">{{ $a->report->code }}</a></td><td>{{ $a->supervisor->name }}@if($a->ended_at) <span class="text-xs text-slate-400">(berakhir)</span>@endif</td><td class="whitespace-nowrap">{{ $a->assigned_at->format('d-m-Y H:i') }}</td></tr>
            @empty
                <tr><td colspan="3" class="text-slate-500">Belum ada penugasan.</td></tr>
            @endforelse
        </tbody></table>
    </div>
</div>
@endsection
