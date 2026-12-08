{{-- Riwayat lengkap untuk petugas internal (termasuk catatan internal) --}}
<div class="card">
    <h2 class="font-semibold mb-2">Riwayat status dan catatan</h2>
    <ol class="border-l-2 border-orange-200 pl-4 space-y-3 text-sm">
        @foreach($report->statusHistories as $h)
            <li>
                <p class="text-xs text-slate-500">{{ $h->created_at->translatedFormat('d M Y H:i') }} &middot; {{ $h->actor->name }} ({{ $h->actor->roleLabel() }})</p>
                <p>{{ $h->old_status === $h->new_status ? 'Catatan perkembangan' : ($h->old_status ? \App\Models\Report::STATUSES[$h->old_status].' ke ' : '').\App\Models\Report::STATUSES[$h->new_status] }}
                    @if($h->is_internal)<span class="badge bg-slate-200 text-slate-700">internal</span>@endif</p>
                @if($h->note)<p class="text-slate-600">{{ $h->note }}</p>@endif
            </li>
        @endforeach
    </ol>
    @if($report->priorityHistories->isNotEmpty())
        <h3 class="font-semibold mt-4 mb-2 text-sm">Riwayat urgensi</h3>
        <ul class="space-y-2 text-sm">
            @foreach($report->priorityHistories as $p)
                <li><span class="text-xs text-slate-500">{{ $p->created_at->translatedFormat('d M Y H:i') }} &middot; {{ $p->actor->name }}</span><br>
                    {{ \App\Models\Report::URGENCIES[$p->old_urgency] }} ke {{ \App\Models\Report::URGENCIES[$p->new_urgency] }}: {{ $p->reason }}</li>
            @endforeach
        </ul>
    @endif
</div>
