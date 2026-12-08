<div class="overflow-x-auto">
<table class="table">
    <thead><tr><th>Nomor</th><th>Judul</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse($reports as $r)
        <tr>
            <td class="whitespace-nowrap">{{ $r->code }}</td>
            <td>{{ $r->title }}</td>
            <td class="whitespace-nowrap">{{ $r->created_at->format('d-m-Y') }}</td>
            <td>@include('partials.status', ['status' => $r->status])</td>
            <td><a href="{{ route('citizen.reports.show', $r) }}" class="text-orange-700">Detail</a></td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-slate-500">Belum ada laporan.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
