@extends('layouts.app', ['title' => 'Kategori'])
@section('content')
<h1 class="text-xl font-bold mb-1">Kategori Infrastruktur dan Jenis Kerusakan</h1>
<p class="text-sm text-slate-500 mb-4">Kategori tidak dihapus, cukup dinonaktifkan supaya laporan lama tetap utuh. Kategori nonaktif tidak muncul di formulir laporan baru.</p>
<div class="grid lg:grid-cols-3 gap-4">
    <div class="lg:col-span-2 space-y-4">
        @foreach($categories as $c)
            <div class="card {{ $c->is_active ? '' : 'opacity-70' }}">
                <form method="POST" action="{{ route('admin.categories.update', $c) }}" class="flex flex-wrap gap-2 items-end">
                    @csrf @method('PUT')
                    <div class="flex-1 min-w-40"><label class="label">Kategori</label><input name="name" value="{{ $c->name }}" class="input font-semibold"></div>
                    <div class="flex-1 min-w-40"><label class="label">Deskripsi</label><input name="description" value="{{ $c->description }}" class="input"></div>
                    <select name="is_active" class="input w-auto"><option value="1" @selected($c->is_active)>Aktif</option><option value="0" @selected(! $c->is_active)>Nonaktif</option></select>
                    <button class="btn btn-sm">Simpan</button>
                </form>
                <div class="mt-3 pl-4 border-l-2 border-slate-200 space-y-2">
                    @foreach($c->damageCategories as $d)
                        <form method="POST" action="{{ route('admin.damages.update', $d) }}" class="flex flex-wrap gap-2 items-center">
                            @csrf @method('PUT')
                            <input name="name" value="{{ $d->name }}" class="input flex-1 min-w-32">
                            <input type="hidden" name="description" value="{{ $d->description }}">
                            <select name="is_active" class="input w-auto"><option value="1" @selected($d->is_active)>Aktif</option><option value="0" @selected(! $d->is_active)>Nonaktif</option></select>
                            <button class="btn btn-sm">Simpan</button>
                        </form>
                    @endforeach
                    <form method="POST" action="{{ route('admin.damages.store') }}" class="flex gap-2">
                        @csrf
                        <input type="hidden" name="infrastructure_category_id" value="{{ $c->id }}">
                        <input name="name" class="input" placeholder="Tambah jenis kerusakan" required>
                        <button class="btn btn-sm">Tambah</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
    <form method="POST" action="{{ route('admin.categories.store') }}" class="card space-y-3 h-fit">
        @csrf
        <h2 class="font-semibold">Tambah kategori infrastruktur</h2>
        <div><label class="label">Nama</label><input name="name" class="input" required></div>
        <div><label class="label">Deskripsi</label><input name="description" class="input"></div>
        <button class="btn btn-primary w-full">Tambah</button>
    </form>
</div>
@endsection
