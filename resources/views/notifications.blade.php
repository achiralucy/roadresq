@extends('layouts.app', ['title' => 'Notifikasi'])
@section('content')
<div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-bold">Notifikasi</h1>
    <form method="POST" action="{{ route('citizen.notifications.readAll') }}">@csrf<button class="btn btn-sm">Tandai semua dibaca</button></form>
</div>
<div class="card divide-y divide-slate-100 p-0">
    @forelse($notifications as $n)
        <a href="{{ route('citizen.notifications.read', $n) }}" class="block px-5 py-3 hover:bg-slate-50 {{ $n->read_at ? '' : 'bg-orange-50' }}">
            <p class="font-medium text-sm">{{ $n->title }} @unless($n->read_at)<span class="badge bg-orange-600 text-white">baru</span>@endunless</p>
            <p class="text-sm text-slate-600">{{ $n->message }}</p>
            <p class="text-xs text-slate-400">{{ $n->created_at->translatedFormat('d M Y H:i') }}</p>
        </a>
    @empty
        <p class="px-5 py-4 text-sm text-slate-500">Belum ada notifikasi.</p>
    @endforelse
</div>
<div class="mt-4">{{ $notifications->links() }}</div>
@endsection
