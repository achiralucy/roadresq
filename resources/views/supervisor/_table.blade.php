<div class="overflow-x-auto">
<table class="table">
    <thead><tr><th>Nomor</th><th>Judul</th><th>Kategori</th><th>Urgensi</th><th>Status</th><th>Tanggal</th><th></th></tr></thead>
    <tbody>
    @forelse($reports as $r)
        <tr>
            <td class="whitespace-nowrap">{{ $r->code }}</td>
            <td>{{ $r->title }}</td>
            <td>{{ $r->infrastructureCategory->name }}</td>
            <td>@include('partials.urgency', ['urgency' => $r->urgency])</td>
            <td>@include('partials.status', ['status' => $r->status])</td>
            <td class="whitespace-nowrap">{{ $r->created_at->format('d-m-Y') }}</td>
            <td><a href="{{ route('supervisor.reports.show', $r) }}" class="text-orange-700">Buka</a></td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-slate-500">Belum ada laporan yang ditugaskan.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
