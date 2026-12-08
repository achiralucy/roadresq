@extends('layouts.app', ['title' => 'Semua Laporan'])
@section('content')
<h1 class="text-xl font-bold mb-4">Daftar Global Laporan</h1>
@php($extra = '<div><label class="label">Penugasan</label><select name="assignment" class="input"><option value="">Semua</option><option value="belum" '.(request('assignment') === 'belum' ? 'selected' : '').'>Belum ditugaskan</option><option value="sudah" '.(request('assignment') === 'sudah' ? 'selected' : '').'>Sudah ditugaskan</option></select></div>')
@include('partials.filters', ['exportRoute' => 'dinas.reports.export', 'extra' => $extra])
<div class="card overflow-x-auto">
<table class="table">
    <thead><tr><th>Nomor</th><th>Judul</th><th>Kategori</th><th>Urgensi</th><th>Status</th><th>Pengawas aktif</th><th></th></tr></thead>
    <tbody>
    @forelse($reports as $r)
        <tr>
            <td class="whitespace-nowrap">{{ $r->code }}</td>
            <td>{{ $r->title }}</td>
            <td>{{ $r->infrastructureCategory->name }}</td>
            <td>@include('partials.urgency', ['urgency' => $r->urgency])</td>
            <td>@include('partials.status', ['status' => $r->status])</td>
            <td>{{ $r->activeAssignments->map(fn ($a) => $a->supervisor->name)->join(', ') ?: '-' }}</td>
            <td><a href="{{ route('dinas.reports.show', $r) }}" class="text-orange-700">Kelola</a></td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-slate-500">Tidak ada laporan.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $reports->links() }}</div>
@endsection
