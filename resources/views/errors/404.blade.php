@extends('layouts.app', ['title' => 'Halaman tidak ditemukan'])
@section('content')
<div class="card max-w-lg mx-auto text-center">
    <p class="text-4xl font-bold text-orange-600">404</p>
    <h1 class="text-lg font-semibold mt-2">Halaman tidak ditemukan</h1>
    <p class="text-sm text-slate-600 mt-1">{{ $exception->getMessage() ?: 'Data yang dicari tidak ada atau Anda tidak berhak melihatnya.' }}</p>
    <a href="{{ url('/') }}" class="btn mt-4">Kembali ke beranda</a>
</div>
@endsection
