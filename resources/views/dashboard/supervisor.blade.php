@extends('layouts.app', ['title' => 'Dashboard Pengawas'])
@section('content')
<h1 class="text-xl font-bold mb-1">Dashboard Pengawas Lapangan</h1>
<p class="text-sm text-slate-500 mb-4">Angka di bawah hanya menghitung laporan yang ditugaskan kepada Anda.</p>
<div class="grid grid-cols-2 md:grid-cols-6 gap-3 mb-6">
    @foreach(\App\Models\Report::STATUSES as $k => $v)
        @include('partials.stat', ['label' => $v, 'value' => $counts[$k]])
    @endforeach
</div>
<div class="card">
    <div class="flex justify-between mb-3"><h2 class="font-semibold">Laporan terbaru yang ditugaskan</h2><a href="{{ route('supervisor.reports.index') }}" class="text-sm text-orange-700">Lihat semua</a></div>
    @include('supervisor._table', ['reports' => $latest])
</div>
@endsection
