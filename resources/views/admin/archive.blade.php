@extends('layouts.app', ['title' => 'Arsip Laporan'])
@section('content')
<h1 class="text-xl font-bold mb-4">Pengarsipan Laporan</h1>
<div class="flex gap-2 mb-4">
    <a href="{{ route('admin.archive', ['tab' => 'aktif']) }}" class="btn {{ $tab === 'aktif' ? 'btn-primary' : '' }}">Laporan aktif</a>
    <a href="{{ route('admin.archive', ['tab' => 'arsip']) }}" class="btn {{ $tab === 'arsip' ? 'btn-primary' : '' }}">Sudah diarsipkan</a>
</div>
<form method="GET" class="card flex flex-wrap gap-3 items-end mb-4">
    <input type="hidden" name="tab" value="{{ $tab }}">
    <div class="flex-1 min-w-40"><label class="label">Cari</label><input name="q" value="{{ request('q') }}" class="input"></div>
    <div><label class="label">Status</label><select name="status" class="input"><option value="">Semua</option>
        @foreach(\App\Models\Report::STATUSES as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach</select></div>
    <button class="btn btn-primary">Cari</button>
</form>
<div class="card overflow-x-auto">
<table class="table">
    <thead><tr><th>Nomor</th><th>Judul</th><th>Status</th><th>{{ $tab === 'arsip' ? 'Diarsipkan' : 'Dibuat' }}</th><th class="w-72">Aksi</th></tr></thead>
    <tbody>
    @forelse($reports as $r)
        <tr>
            <td class="whitespace-nowrap"><a href="{{ route('admin.archive.show', $r) }}" class="text-orange-700">{{ $r->code }}</a></td>
            <td>{{ $r->title }}</td>
            <td>@include('partials.status', ['status' => $r->status])</td>
            <td class="whitespace-nowrap">{{ ($tab === 'arsip' ? $r->archived_at : $r->created_at)->format('d-m-Y') }}</td>
            <td>
                @if($tab === 'arsip')
                    <form method="POST" action="{{ route('admin.archive.restore', $r) }}" class="flex gap-1">@csrf<input name="reason" class="input" placeholder="Alasan (opsional)"><button class="btn btn-sm">Pulihkan</button></form>
                @else
                    <form method="POST" action="{{ route('admin.archive.store', $r) }}" class="flex gap-1" data-confirm="Arsipkan laporan {{ $r->code }}?">@csrf<input name="reason" class="input" placeholder="Alasan (wajib)" required><button class="btn btn-sm">Arsipkan</button></form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-slate-500">Tidak ada data.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $reports->links() }}</div>
@endsection
