@extends('layouts.app', ['title' => 'Profil'])
@section('content')
<div class="max-w-lg card">
    <h1 class="text-xl font-bold mb-1">Profil</h1>
    <p class="text-sm text-slate-500 mb-4">{{ $user->email }} &middot; {{ $user->roleLabel() }}</p>
    <form method="POST" action="{{ route('profile') }}" class="space-y-4">
        @csrf @method('PUT')
        <div><label class="label">Nama</label><input name="name" value="{{ old('name', $user->name) }}" class="input" required></div>
        <div><label class="label">No. HP</label><input name="phone" value="{{ old('phone', $user->phone) }}" class="input"></div>
        <hr class="border-slate-200">
        <p class="text-sm text-slate-500">Isi bagian ini hanya jika ingin ganti kata sandi.</p>
        <div><label class="label">Kata sandi sekarang</label><input type="password" name="current_password" class="input"></div>
        <div><label class="label">Kata sandi baru</label><input type="password" name="password" class="input"></div>
        <div><label class="label">Ulangi kata sandi baru</label><input type="password" name="password_confirmation" class="input"></div>
        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
