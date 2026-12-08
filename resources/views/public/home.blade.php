@extends('layouts.app', ['title' => 'Beranda'])
@section('content')
<section class="card mb-6 bg-gradient-to-r from-orange-50 to-white">
    <h1 class="text-2xl sm:text-3xl font-bold">Lihat jalan rusak? Laporkan di sini.</h1>
    <p class="mt-2 text-slate-600 max-w-2xl">RoadResQ Web dipakai untuk melaporkan kerusakan infrastruktur publik seperti jalan, jembatan, drainase, trotoar, dan lampu jalan di wilayah {{ $region }}. Setiap laporan diperiksa petugas dan perkembangannya bisa dipantau bersama.</p>
    <div class="mt-4 flex flex-wrap gap-2">
        @guest<a href="{{ route('register') }}" class="btn btn-primary">Buat akun dan lapor</a>@endguest
        @auth @if(auth()->user()->hasRole('masyarakat'))<a href="{{ route('citizen.reports.create') }}" class="btn btn-primary">Buat laporan</a>@endif @endauth
        <a href="{{ route('public.index') }}" class="btn">Lihat laporan publik</a>
    </div>
</section>

<div class="grid grid-cols-3 gap-3 mb-6">
    @include('partials.stat', ['label' => 'Laporan terverifikasi', 'value' => $stats['total']])
    @include('partials.stat', ['label' => 'Sedang ditangani', 'value' => $stats['penanganan']])
    @include('partials.stat', ['label' => 'Selesai', 'value' => $stats['selesai']])
</div>

<h2 class="font-semibold mb-3">Laporan terbaru</h2>
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
    @forelse($latest as $r)
        <a href="{{ route('public.show', $r) }}" class="card hover:border-orange-300">
            <div class="flex justify-between gap-2 text-xs text-slate-500"><span>{{ $r->code }}</span>@include('partials.status', ['status' => $r->status])</div>
            <p class="font-medium mt-2">{{ $r->title }}</p>
            <p class="text-xs text-slate-500 mt-1">{{ $r->infrastructureCategory->name }} &middot; {{ $r->created_at->translatedFormat('d M Y') }}</p>
        </a>
    @empty
        <p class="text-sm text-slate-500">Belum ada laporan yang dipublikasikan.</p>
    @endforelse
</div>
@endsection
