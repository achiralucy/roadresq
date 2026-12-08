@php($colors = ['rendah' => 'bg-slate-100 text-slate-700', 'sedang' => 'bg-amber-100 text-amber-800', 'tinggi' => 'bg-red-100 text-red-800'])
<span class="badge {{ $colors[$urgency] ?? '' }}">{{ \App\Models\Report::URGENCIES[$urgency] ?? $urgency }}</span>
