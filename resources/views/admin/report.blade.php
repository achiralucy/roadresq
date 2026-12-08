@extends('layouts.app', ['title' => $report->code])
@section('content')
<a href="{{ route('admin.archive') }}" class="text-sm text-orange-700">&larr; Arsip laporan</a>
<div class="grid lg:grid-cols-2 gap-4 mt-2">
    <div class="card">
        <p class="text-xs text-slate-500">{{ $report->code }}</p>
        <h1 class="text-xl font-bold">{{ $report->title }}</h1>
        <p class="text-sm text-slate-600">{{ $report->infrastructureCategory->name }} - {{ $report->damageCategory->name }}</p>
        <div class="flex gap-2 mt-2">@include('partials.status', ['status' => $report->status])
            @if($report->archived_at)<span class="badge bg-slate-700 text-white">Diarsipkan {{ $report->archived_at->format('d-m-Y') }}</span>@endif</div>
        <p class="text-xs text-slate-500 mt-3">Tampilan hanya-baca untuk administrasi arsip. Penanganan laporan dilakukan oleh Pengawas Lapangan.</p>
    </div>
    <div class="card">
        <h2 class="font-semibold mb-2">Riwayat arsip dan pemulihan</h2>
        <ul class="text-sm space-y-2">
            @forelse($report->archiveHistories as $h)
                <li><span class="text-xs text-slate-500">{{ $h->created_at->format('d-m-Y H:i') }} &middot; {{ $h->actor->name }}</span><br>{{ $h->action === 'archive' ? 'Diarsipkan' : 'Dipulihkan' }}{{ $h->reason ? ': '.$h->reason : '' }}</li>
            @empty
                <li class="text-slate-500">Belum pernah diarsipkan.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
