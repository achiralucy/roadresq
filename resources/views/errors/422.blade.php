@extends('layouts.app', ['title' => 'Aksi tidak bisa diproses'])
@section('content')
<div class="card max-w-lg mx-auto text-center">
    <p class="text-4xl font-bold text-orange-600">422</p>
    <h1 class="text-lg font-semibold mt-2">Aksi tidak bisa diproses</h1>
    <p class="text-sm text-slate-600 mt-1">{{ $exception->getMessage() ?: 'Kondisi data saat ini tidak memungkinkan aksi tersebut.' }}</p>
    <a href="{{ url('/') }}" class="btn mt-4">Kembali ke beranda</a>
</div>
@endsection
