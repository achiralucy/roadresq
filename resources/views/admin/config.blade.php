@extends('layouts.app', ['title' => 'Konfigurasi'])
@section('content')
<div class="max-w-xl card">
    <h1 class="text-xl font-bold mb-1">Konfigurasi Sistem dan Wilayah</h1>
    <p class="text-sm text-slate-500 mb-4">Nilai awal diambil dari environment variable container. Nama wilayah, batas wilayah, dan penyedia peta masih placeholder sampai ditetapkan.</p>
    <form method="POST" action="{{ route('admin.config') }}" class="space-y-4">
        @csrf @method('PUT')
        @foreach($keys as $k => $label)
            <div><label class="label">{{ $label }}</label><input name="{{ $k }}" value="{{ old($k, $values[$k]) }}" class="input"></div>
        @endforeach
        <p class="text-xs text-slate-500">Validasi geofence belum aktif. Saat ini koordinat hanya dicek format dan rentangnya.</p>
        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
