{{-- Penyedia peta belum ditentukan (PRD 20.1), jadi lokasi ditampilkan sebagai koordinat + placeholder peta --}}
<div class="rounded-md border border-dashed border-slate-300 bg-slate-50 p-4 text-sm">
    <p class="font-medium">Koordinat: {{ number_format($report->latitude, 7) }}, {{ number_format($report->longitude, 7) }}</p>
    @if($report->address)<p class="text-slate-600">Keterangan lokasi: {{ $report->address }}</p>@endif
    <p class="text-xs text-slate-500 mt-2">[Area peta - penyedia peta belum ditentukan]</p>
</div>
