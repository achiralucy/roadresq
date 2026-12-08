@extends('layouts.app', ['title' => 'Pengguna'])
@section('content')
<h1 class="text-xl font-bold mb-4">Manajemen Pengguna dan Role</h1>
<div class="grid lg:grid-cols-3 gap-4">
    <div class="lg:col-span-2">
        <form method="GET" class="card flex flex-wrap gap-3 items-end mb-4">
            <div class="flex-1 min-w-40"><label class="label">Cari</label><input name="q" value="{{ request('q') }}" class="input" placeholder="Nama atau email"></div>
            <div><label class="label">Role</label><select name="role" class="input"><option value="">Semua</option>
                @foreach(\App\Models\User::ROLES as $k => $v)<option value="{{ $k }}" @selected(request('role') === $k)>{{ $v }}</option>@endforeach</select></div>
            <button class="btn btn-primary">Cari</button>
        </form>
        <div class="card overflow-x-auto">
            <table class="table">
                <thead><tr><th>Nama</th><th>Role</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @foreach($users as $u)
                    <tr>
                        <td>{{ $u->name }}<br><span class="text-xs text-slate-500">{{ $u->email }}</span></td>
                        <td colspan="3">
                            <form method="POST" action="{{ route('admin.users.update', $u) }}" class="flex flex-wrap gap-2 items-center">
                                @csrf @method('PUT')
                                <select name="role" class="input w-auto">@foreach(\App\Models\User::ROLES as $k => $v)<option value="{{ $k }}" @selected($u->role === $k)>{{ $v }}</option>@endforeach</select>
                                <select name="is_active" class="input w-auto"><option value="1" @selected($u->is_active)>Aktif</option><option value="0" @selected(! $u->is_active)>Nonaktif</option></select>
                                <button class="btn btn-sm">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $users->links() }}</div>
    </div>
    <form method="POST" action="{{ route('admin.users.store') }}" class="card space-y-3 h-fit">
        @csrf
        <h2 class="font-semibold">Tambah akun</h2>
        <p class="text-xs text-slate-500">Dipakai untuk membuat akun Pengawas Lapangan, Pegawai Dinas, atau Super Admin.</p>
        <div><label class="label">Nama</label><input name="name" class="input" required></div>
        <div><label class="label">Email</label><input type="email" name="email" class="input" required></div>
        <div><label class="label">No. HP</label><input name="phone" class="input"></div>
        <div><label class="label">Role</label><select name="role" class="input">@foreach(\App\Models\User::ROLES as $k => $v)<option value="{{ $k }}" @selected($k === 'pengawas')>{{ $v }}</option>@endforeach</select></div>
        <div><label class="label">Kata sandi awal</label><input type="password" name="password" class="input" required></div>
        <button class="btn btn-primary w-full">Simpan akun</button>
    </form>
</div>
@endsection
