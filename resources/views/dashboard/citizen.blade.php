@extends('layouts.app', ['title' => 'Dashboard'])
@section('content')
<div class="flex flex-wrap items-center justify-between gap-2 mb-4">
    <h1 class="text-xl font-bold">Halo, {{ auth()->user()->name }}</h1>
    <a href="{{ route('citizen.reports.create') }}" class="btn btn-primary">+ Buat laporan</a>
</div>
@if($unread)
    <a href="{{ route('citizen.notifications') }}" class="block mb-4 rounded-md border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">Ada {{ $unread }} notifikasi baru tentang laporan Anda.</a>
@endif
<div class="grid grid-cols-2 md:grid-cols-6 gap-3 mb-6">
    @foreach(\App\Models\Report::STATUSES as $k => $v)
        @include('partials.stat', ['label' => $v, 'value' => $counts[$k]])
    @endforeach
</div>
<div class="card">
    <h2 class="font-semibold mb-3">Laporan terakhir saya</h2>
    @include('citizen._table', ['reports' => $latest])
</div>
@endsection
