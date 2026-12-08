@extends('layouts.app', ['title' => $report->code])
@section('content')
<a href="{{ route('supervisor.reports.index') }}" class="text-sm text-orange-700">&larr; Laporan ditugaskan</a>
<div class="grid lg:grid-cols-3 gap-4 mt-2">
    <div class="lg:col-span-2 space-y-4">
        @include('partials.report-info')
        @include('partials.history')
    </div>
    <div class="space-y-4">
        <div class="card text-sm">
            <h2 class="font-semibold mb-1">Tim pengawas aktif</h2>
            <ul class="list-disc pl-5">@foreach($report->activeAssignments as $a)<li>{{ $a->supervisor->name }}</li>@endforeach</ul>
        </div>

        @if($report->status === 'menunggu_verifikasi')
            <form method="POST" action="{{ route('supervisor.reports.verify', $report) }}" class="card space-y-2">
                @csrf
                <h2 class="font-semibold">Verifikasi laporan</h2>
                <textarea name="note" rows="2" class="input" placeholder="Catatan hasil pemeriksaan (opsional)"></textarea>
                <button class="btn btn-primary w-full">Verifikasi</button>
            </form>
            <form method="POST" action="{{ route('supervisor.reports.reject', $report) }}" class="card space-y-2" data-confirm="Tolak laporan ini?">
                @csrf
                <h2 class="font-semibold">Tolak laporan</h2>
                <textarea name="reason" rows="2" class="input" required placeholder="Alasan penolakan (wajib)"></textarea>
                <button class="btn btn-danger w-full">Tolak</button>
            </form>
        @endif

        @if(in_array($report->status, ['diverifikasi', 'dalam_penanganan']))
            <form method="POST" action="{{ route('supervisor.reports.status', $report) }}" class="card space-y-2">
                @csrf
                <h2 class="font-semibold">Perbarui status</h2>
                <select name="status" class="input">
                    @foreach($report->allowedNextStatuses() as $s)<option value="{{ $s }}">{{ \App\Models\Report::STATUSES[$s] }}</option>@endforeach
                </select>
                <textarea name="note" rows="2" class="input" placeholder="Catatan untuk pelapor (opsional)"></textarea>
                @if($report->status === 'dalam_penanganan' && $report->completionImages->isEmpty())
                    <p class="text-xs text-red-600">Status Selesai butuh minimal 1 foto penyelesaian.</p>
                @endif
                <button class="btn btn-primary w-full">Simpan status</button>
            </form>
            <form method="POST" action="{{ route('supervisor.reports.completion', $report) }}" enctype="multipart/form-data" class="card space-y-2">
                @csrf
                <h2 class="font-semibold">Unggah foto penyelesaian</h2>
                <input type="file" name="photos[]" multiple accept="image/jpeg,image/webp" class="input" required data-max-files="10" data-error-box="#completion-error">
                <p class="text-xs text-slate-500">JPEG/WebP, maks. 1 MB per foto. Tidak mengurangi kuota 15 foto awal.</p>
                <p id="completion-error" class="text-xs text-red-600"></p>
                <button class="btn w-full">Unggah</button>
            </form>
        @endif

        @unless(in_array($report->status, ['selesai', 'ditolak', 'dibatalkan']))
            <form method="POST" action="{{ route('supervisor.reports.urgency', $report) }}" class="card space-y-2">
                @csrf
                <h2 class="font-semibold">Ubah urgensi</h2>
                <select name="urgency" class="input">
                    @foreach(\App\Models\Report::URGENCIES as $k => $v)<option value="{{ $k }}" @selected($report->urgency === $k)>{{ $v }}</option>@endforeach
                </select>
                <textarea name="reason" rows="2" class="input" required placeholder="Alasan perubahan (wajib)"></textarea>
                <button class="btn w-full">Simpan urgensi</button>
            </form>
        @endunless

        <form method="POST" action="{{ route('supervisor.reports.note', $report) }}" class="card space-y-2">
            @csrf
            <h2 class="font-semibold">Tambah catatan perkembangan</h2>
            <textarea name="note" rows="2" class="input" required></textarea>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_internal" value="1" checked> Catatan internal (tidak terlihat pelapor/publik)</label>
            <button class="btn w-full">Tambah catatan</button>
        </form>
    </div>
</div>
@endsection
