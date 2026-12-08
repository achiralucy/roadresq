@extends('layouts.app', ['title' => 'Laporan Saya'])
@section('content')
<div class="flex flex-wrap items-center justify-between gap-2 mb-4">
    <h1 class="text-xl font-bold">Laporan Saya</h1>
    <a href="{{ route('citizen.reports.create') }}" class="btn btn-primary">+ Buat laporan</a>
</div>
<form method="GET" class="card flex flex-wrap gap-3 items-end mb-4">
    <div class="flex-1 min-w-48"><label class="label">Cari</label><input name="q" value="{{ request('q') }}" class="input"></div>
    <div><label class="label">Status</label><select name="status" class="input"><option value="">Semua</option>
        @foreach(\App\Models\Report::STATUSES as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach</select></div>
    <button class="btn btn-primary">Cari</button>
</form>
<div class="card">@include('citizen._table')</div>
<div class="mt-4">{{ $reports->links() }}</div>
@endsection
