<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'RoadResQ Web' }} - RoadResQ</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col">
<header class="bg-white border-b border-slate-200">
    <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center gap-3">
        <a href="{{ route('home') }}" class="font-bold text-lg text-orange-700">RoadResQ<span class="text-slate-500 font-normal"> Web</span></a>
        <span class="text-xs text-slate-500 hidden sm:inline">{{ \App\Models\SystemConfiguration::get('region_name') }}</span>
        <nav class="ml-auto flex flex-wrap items-center gap-1 text-sm">
            <a href="{{ route('public.index') }}" class="navlink {{ request()->routeIs('public.*') ? 'active' : '' }}">Laporan Publik</a>
            @auth
                @php($u = auth()->user())
                <a href="{{ route('dashboard') }}" class="navlink {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                @if($u->hasRole('masyarakat'))
                    <a href="{{ route('citizen.reports.index') }}" class="navlink {{ request()->routeIs('citizen.reports.*') ? 'active' : '' }}">Laporan Saya</a>
                    @php($unread = $u->appNotifications()->whereNull('read_at')->count())
                    <a href="{{ route('citizen.notifications') }}" class="navlink {{ request()->routeIs('citizen.notifications') ? 'active' : '' }}">Notifikasi @if($unread)<span class="badge bg-red-600 text-white">{{ $unread }}</span>@endif</a>
                @elseif($u->hasRole('pengawas'))
                    <a href="{{ route('supervisor.reports.index') }}" class="navlink {{ request()->routeIs('supervisor.*') ? 'active' : '' }}">Laporan Ditugaskan</a>
                @elseif($u->hasRole('dinas'))
                    <a href="{{ route('dinas.reports.index') }}" class="navlink {{ request()->routeIs('dinas.*') ? 'active' : '' }}">Semua Laporan</a>
                @elseif($u->hasRole('admin'))
                    <a href="{{ route('admin.users') }}" class="navlink {{ request()->routeIs('admin.users') ? 'active' : '' }}">Pengguna</a>
                    <a href="{{ route('admin.categories') }}" class="navlink {{ request()->routeIs('admin.categories') ? 'active' : '' }}">Kategori</a>
                    <a href="{{ route('admin.archive') }}" class="navlink {{ request()->routeIs('admin.archive*') ? 'active' : '' }}">Arsip</a>
                    <a href="{{ route('admin.config') }}" class="navlink {{ request()->routeIs('admin.config') ? 'active' : '' }}">Konfigurasi</a>
                @endif
                <a href="{{ route('profile') }}" class="navlink {{ request()->routeIs('profile') ? 'active' : '' }}">{{ $u->name }} <span class="text-xs text-slate-400">({{ $u->roleLabel() }})</span></a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="navlink">Keluar</button></form>
            @else
                <a href="{{ route('login') }}" class="navlink">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
            @endauth
        </nav>
    </div>
</header>

<main class="flex-1 max-w-6xl w-full mx-auto px-4 py-6">
    @if(session('success'))
        <div class="mb-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif
    @yield('content')
</main>

<footer class="text-center text-xs text-slate-500 py-4">
    RoadResQ Web &middot; Sistem Pelaporan dan Monitoring Kerusakan Infrastruktur Publik &middot; UAP Cloud Computing Kelompok 1
</footer>
</body>
</html>
