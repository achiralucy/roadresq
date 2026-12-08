<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #222; }
    h1 { font-size: 14px; margin: 0; }
    .meta { margin: 4px 0 10px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #999; padding: 3px 4px; vertical-align: top; }
    th { background: #eee; }
</style>
</head>
<body>
<h1>RoadResQ Web - {{ $title }}</h1>
<div class="meta">
    Wilayah: {{ $region }}<br>
    Dibuat: {{ $generated_at }}<br>
    @foreach($filters as $k => $v){{ $k }}: {{ $v }}<br>@endforeach
    Jumlah data: {{ $reports->count() }}
</div>
<table>
    <thead><tr><th>No</th><th>Nomor</th><th>Tanggal</th><th>Judul</th><th>Kategori</th><th>Jenis Kerusakan</th><th>Urgensi</th><th>Status</th><th>Koordinat</th><th>Alamat</th>@if($withAssignees)<th>Pengawas Aktif</th>@endif</tr></thead>
    <tbody>
    @forelse($reports as $i => $r)
        <tr>
            <td>{{ $i + 1 }}</td><td>{{ $r->code }}</td><td>{{ $r->created_at->format('d-m-Y') }}</td><td>{{ $r->title }}</td>
            <td>{{ $r->infrastructureCategory->name }}</td><td>{{ $r->damageCategory->name }}</td><td>{{ $r->urgencyLabel() }}</td>
            <td>{{ $r->statusLabel() }}</td><td>{{ $r->latitude }}, {{ $r->longitude }}</td><td>{{ $r->address }}</td>
            @if($withAssignees)<td>{{ $r->activeAssignments->map(fn ($a) => $a->supervisor->name)->join(', ') }}</td>@endif
        </tr>
    @empty
        <tr><td colspan="11">Tidak ada data.</td></tr>
    @endforelse
    </tbody>
</table>
</body>
</html>
