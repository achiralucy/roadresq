@php($colors = [
    'menunggu_verifikasi' => 'bg-yellow-100 text-yellow-800',
    'diverifikasi' => 'bg-blue-100 text-blue-800',
    'dalam_penanganan' => 'bg-indigo-100 text-indigo-800',
    'selesai' => 'bg-green-100 text-green-800',
    'ditolak' => 'bg-red-100 text-red-800',
    'dibatalkan' => 'bg-slate-200 text-slate-700',
])
<span class="badge {{ $colors[$status] ?? 'bg-slate-100' }}">{{ \App\Models\Report::STATUSES[$status] ?? $status }}</span>
