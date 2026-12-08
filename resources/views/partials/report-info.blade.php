<div class="card">
    <p class="text-xs text-slate-500">{{ $report->code }} &middot; {{ $report->created_at->translatedFormat('d M Y H:i') }}</p>
    <h1 class="text-xl font-bold">{{ $report->title }}</h1>
    <p class="text-sm text-slate-600">{{ $report->infrastructureCategory->name }} - {{ $report->damageCategory->name }}</p>
    <div class="flex gap-2 mt-2">@include('partials.status', ['status' => $report->status]) @include('partials.urgency', ['urgency' => $report->urgency])</div>
    <p class="text-sm mt-3"><span class="text-slate-500">Pelapor:</span> {{ $report->reporter->name }} ({{ $report->reporter->email }}{{ $report->reporter->phone ? ', '.$report->reporter->phone : '' }})</p>
    <p class="mt-3 whitespace-pre-line">{{ $report->description }}</p>
    <div class="mt-4">@include('partials.location')</div>
    <h2 class="font-semibold mt-5 mb-2">Foto awal ({{ $report->initialImages->count() }}/15)</h2>
    @include('partials.photos', ['images' => $report->initialImages])
    <h2 class="font-semibold mt-5 mb-2">Foto penyelesaian ({{ $report->completionImages->count() }})</h2>
    @include('partials.photos', ['images' => $report->completionImages])
</div>
