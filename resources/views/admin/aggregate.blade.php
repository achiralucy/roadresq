@extends('layouts.app', ['title' => 'Rekap Agregat'])
@section('content')
<h1 class="text-xl font-bold mb-1">Rekap Agregat Sistem</h1>
<p class="text-sm text-slate-500 mb-4">Ringkasan angka tingkat sistem. Halaman ini tidak punya fungsi verifikasi atau penanganan laporan.</p>
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
    @include('partials.stat', ['label' => 'Total laporan', 'value' => $total])
    @include('partials.stat', ['label' => 'Diarsipkan', 'value' => $archived])
    @include('partials.stat', ['label' => 'Email terkirim', 'value' => $emailSent])
    <div class="card"><p class="text-xs text-slate-500">Email gagal</p><p class="text-2xl font-bold mt-1 {{ $emailFailed ? 'text-red-600' : '' }}">{{ $emailFailed }}</p>
        @if($emailFailed)<form method="POST" action="{{ route('admin.emails.retry') }}">@csrf<button class="btn btn-sm mt-1">Kirim ulang</button></form>@endif</div>
</div>
<div class="grid md:grid-cols-3 gap-4">
    <div class="card">
        <h2 class="font-semibold mb-2">Per status</h2>
        <table class="table"><tbody>
            @foreach(\App\Models\Report::STATUSES as $k => $v)<tr><td>{{ $v }}</td><td class="text-right">{{ $byStatus[$k] ?? 0 }}</td></tr>@endforeach
        </tbody></table>
    </div>
    <div class="card">
        <h2 class="font-semibold mb-2">Per kategori</h2>
        <table class="table"><tbody>
            @foreach($byCategory as $c)<tr><td>{{ $c->name }} @unless($c->is_active)<span class="text-xs text-slate-400">(nonaktif)</span>@endunless</td><td class="text-right">{{ $c->reports_count }}</td></tr>@endforeach
        </tbody></table>
    </div>
    <div class="card">
        <h2 class="font-semibold mb-2">Per bulan (12 bulan terakhir)</h2>
        @php($max = max(1, $byMonth->max() ?? 1))
        <div class="space-y-1">
            @forelse($byMonth as $bulan => $jml)
                <div class="flex items-center gap-2 text-sm"><span class="w-16 text-slate-500">{{ $bulan }}</span><div class="h-3 bg-orange-400 rounded" style="width: {{ round($jml / $max * 100) }}%"></div><span>{{ $jml }}</span></div>
            @empty
                <p class="text-sm text-slate-500">Belum ada data.</p>
            @endforelse
        </div>
    </div>
    <div class="card">
        <h2 class="font-semibold mb-2">Akun per role</h2>
        <table class="table"><tbody>
            @foreach(\App\Models\User::ROLES as $k => $v)<tr><td>{{ $v }}</td><td class="text-right">{{ $users[$k] ?? 0 }}</td></tr>@endforeach
        </tbody></table>
    </div>
</div>
@endsection
