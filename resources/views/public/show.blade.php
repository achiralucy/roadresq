@extends('layouts.app', ['title' => $report->code])
@section('content')
<a href="{{ route('public.index') }}" class="text-sm text-orange-700">&larr; Kembali ke daftar</a>
<div class="card mt-2">
    <div class="flex flex-wrap justify-between gap-2">
        <div>
            <p class="text-xs text-slate-500">{{ $report->code }} &middot; dilaporkan {{ $report->created_at->translatedFormat('d M Y') }}</p>
            <h1 class="text-xl font-bold">{{ $report->title }}</h1>
            <p class="text-sm text-slate-600">{{ $report->infrastructureCategory->name }} - {{ $report->damageCategory->name }}</p>
        </div>
        <div class="flex gap-2 items-start">@include('partials.status', ['status' => $report->status]) @include('partials.urgency', ['urgency' => $report->urgency])</div>
    </div>
    <p class="mt-4 whitespace-pre-line">{{ $report->description }}</p>
    <div class="mt-4">@include('partials.location')</div>
    <h2 class="font-semibold mt-5 mb-2">Foto kerusakan</h2>
    @include('partials.photos', ['images' => $report->initialImages])
    @if($report->completionImages->isNotEmpty())
        <h2 class="font-semibold mt-5 mb-2">Foto penyelesaian</h2>
        @include('partials.photos', ['images' => $report->completionImages])
    @endif
    <h2 class="font-semibold mt-5 mb-2">Perkembangan</h2>
    <ol class="border-l-2 border-orange-200 pl-4 space-y-2 text-sm">
        @foreach($timeline->filter(fn ($h) => $h->old_status !== $h->new_status) as $h)
            <li><span class="text-slate-500">{{ $h->created_at->translatedFormat('d M Y H:i') }}</span> - {{ \App\Models\Report::STATUSES[$h->new_status] }}</li>
        @endforeach
    </ol>
</div>
@endsection
