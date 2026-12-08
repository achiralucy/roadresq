@extends('layouts.app', ['title' => $report->code])
@section('content')
<a href="{{ route('dinas.reports.index') }}" class="text-sm text-orange-700">&larr; Semua laporan</a>
<div class="grid lg:grid-cols-3 gap-4 mt-2">
    <div class="lg:col-span-2 space-y-4">
        @include('partials.report-info')
        @include('partials.history')
    </div>
    <div class="space-y-4">
        @unless(in_array($report->status, ['selesai', 'ditolak', 'dibatalkan']))
            <form method="POST" action="{{ route('dinas.reports.assign', $report) }}" class="card space-y-2">
                @csrf
                <h2 class="font-semibold">Tetapkan Pengawas Lapangan</h2>
                <p class="text-xs text-slate-500">Boleh pilih lebih dari satu. Setiap pengawas baru akan dikirimi email.</p>
                <div class="max-h-56 overflow-y-auto space-y-1">
                    @foreach($supervisors as $s)
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" name="supervisor_ids[]" value="{{ $s->id }}" @checked(in_array($s->id, $activeIds)) @disabled(in_array($s->id, $activeIds))>
                            {{ $s->name }} @if(in_array($s->id, $activeIds))<span class="text-xs text-green-700">(aktif)</span>@endif
                        </label>
                    @endforeach
                </div>
                <input name="note" class="input" placeholder="Catatan penugasan (opsional)">
                <button class="btn btn-primary w-full">Tugaskan</button>
            </form>
        @endunless
        <div class="card">
            <h2 class="font-semibold mb-2">Riwayat penugasan</h2>
            <ul class="space-y-3 text-sm">
                @forelse($report->assignments as $a)
                    <li class="border-b border-slate-100 pb-2">
                        <p class="font-medium">{{ $a->supervisor->name }} @if($a->ended_at)<span class="badge bg-slate-200">berakhir</span>@else<span class="badge bg-green-100 text-green-800">aktif</span>@endif</p>
                        <p class="text-xs text-slate-500">Ditugaskan {{ $a->assigned_at->format('d-m-Y H:i') }} oleh {{ $a->assignedBy->name }}</p>
                        @if($a->assignment_note)<p class="text-xs">{{ $a->assignment_note }}</p>@endif
                        @if($a->ended_at)
                            <p class="text-xs text-slate-500">Diakhiri {{ $a->ended_at->format('d-m-Y H:i') }} oleh {{ $a->endedBy?->name }}</p>
                        @else
                            <form method="POST" action="{{ route('dinas.assignments.end', $a) }}" data-confirm="Akhiri penugasan {{ $a->supervisor->name }}?">@csrf<button class="btn btn-sm mt-1">Akhiri penugasan</button></form>
                        @endif
                    </li>
                @empty
                    <li class="text-slate-500">Belum ada penugasan.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
