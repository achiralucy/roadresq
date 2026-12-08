@extends('layouts.app', ['title' => 'Akses ditolak'])
@section('content')
<div class="card max-w-lg mx-auto text-center">
    <p class="text-4xl font-bold text-orange-600">403</p>
    <h1 class="text-lg font-semibold mt-2">Akses ditolak</h1>
    <p class="text-sm text-slate-600 mt-1">{{ $exception->getMessage() ?: 'Anda tidak punya hak untuk membuka halaman ini.' }}</p>
    <a href="{{ url('/') }}" class="btn mt-4">Kembali ke beranda</a>
</div>
@endsection
