@extends('layouts.app', ['title' => 'Laporan Publik'])
@section('content')
<h1 class="text-xl font-bold mb-1">Laporan Publik</h1>
<p class="text-sm text-slate-500 mb-4">Hanya laporan yang sudah diverifikasi petugas yang ditampilkan di sini.</p>
<form method="GET" class="card flex flex-wrap gap-3 items-end mb-4">
    <div class="flex-1 min-w-48"><label class="label">Cari</label><input name="q" value="{{ request('q') }}" class="input" placeholder="Judul atau nomor laporan"></div>
    <div><label class="label">Kategori</label><select name="category" class="input"><option value="">Semua</option>
        @foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
    <div><label class="label">Status</label><select name="status" class="input"><option value="">Semua</option>
        @foreach(\App\Models\Report::PUBLIC_STATUSES as $s)<option value="{{ $s }}" @selected(request('status') === $s)>{{ \App\Models\Report::STATUSES[$s] }}</option>@endforeach</select></div>
    <button class="btn btn-primary">Cari</button>
</form>
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
    @forelse($reports as $r)
        <a href="{{ route('public.show', $r) }}" class="card hover:border-orange-300">
            <div class="flex justify-between gap-2 text-xs text-slate-500"><span>{{ $r->code }}</span>@include('partials.status', ['status' => $r->status])</div>
            <p class="font-medium mt-2">{{ $r->title }}</p>
            <p class="text-xs text-slate-500 mt-1">{{ $r->infrastructureCategory->name }} - {{ $r->damageCategory->name }}</p>
            <p class="text-xs text-slate-500">{{ $r->created_at->translatedFormat('d M Y') }} &middot; Urgensi {{ $r->urgencyLabel() }}</p>
        </a>
    @empty
        <p class="text-sm text-slate-500">Tidak ada laporan yang cocok.</p>
    @endforelse
</div>
<div class="mt-4">{{ $reports->links() }}</div>
@endsection
