@extends('layouts.app', ['title' => $report->code])
@section('content')
<a href="{{ route('citizen.reports.index') }}" class="text-sm text-orange-700">&larr; Laporan saya</a>
<div class="grid lg:grid-cols-3 gap-4 mt-2">
    <div class="lg:col-span-2 card">
        <p class="text-xs text-slate-500">{{ $report->code }} &middot; {{ $report->created_at->translatedFormat('d M Y H:i') }}</p>
        <h1 class="text-xl font-bold">{{ $report->title }}</h1>
        <p class="text-sm text-slate-600">{{ $report->infrastructureCategory->name }} - {{ $report->damageCategory->name }}</p>
        <div class="flex gap-2 mt-2">@include('partials.status', ['status' => $report->status]) @include('partials.urgency', ['urgency' => $report->urgency])</div>
        <p class="mt-4 whitespace-pre-line">{{ $report->description }}</p>
        <div class="mt-4">@include('partials.location')</div>
        <h2 class="font-semibold mt-5 mb-2">Foto awal ({{ $report->initialImages->count() }})</h2>
        @include('partials.photos', ['images' => $report->initialImages])
        @if($report->completionImages->isNotEmpty())
            <h2 class="font-semibold mt-5 mb-2">Foto penyelesaian</h2>
            @include('partials.photos', ['images' => $report->completionImages])
        @endif
    </div>
    <div class="space-y-4">
        @if($report->status === 'menunggu_verifikasi')
            <form method="POST" action="{{ route('citizen.reports.cancel', $report) }}" class="card space-y-2" data-confirm="Yakin membatalkan laporan ini?">
                @csrf
                <p class="text-sm">Laporan masih menunggu verifikasi, jadi masih bisa dibatalkan.</p>
                <input name="reason" class="input" placeholder="Alasan (opsional)">
                <button class="btn btn-danger w-full">Batalkan laporan</button>
            </form>
        @endif
        <div class="card">
            <h2 class="font-semibold mb-2">Riwayat status</h2>
            <ol class="border-l-2 border-orange-200 pl-4 space-y-3 text-sm">
                @foreach($timeline as $h)
                    <li>
                        <p class="text-xs text-slate-500">{{ $h->created_at->translatedFormat('d M Y H:i') }}</p>
                        <p>{{ $h->old_status === $h->new_status ? 'Catatan perkembangan' : \App\Models\Report::STATUSES[$h->new_status] }}</p>
                        @if($h->note)<p class="text-slate-600">{{ $h->note }}</p>@endif
                    </li>
                @endforeach
            </ol>
        </div>
        @if($report->priorityHistories->isNotEmpty())
            <div class="card">
                <h2 class="font-semibold mb-2">Perubahan urgensi</h2>
                @foreach($report->priorityHistories as $p)
                    <p class="text-sm">{{ $p->created_at->translatedFormat('d M Y') }}: {{ \App\Models\Report::URGENCIES[$p->old_urgency] }} ke {{ \App\Models\Report::URGENCIES[$p->new_urgency] }}<br><span class="text-slate-600">{{ $p->reason }}</span></p>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
