@extends('layouts.app', ['title' => 'Daftar'])
@section('content')
<div class="max-w-md mx-auto card">
    <h1 class="text-xl font-bold mb-1">Daftar Akun Masyarakat</h1>
    <p class="text-sm text-slate-500 mb-4">Akun dipakai untuk membuat dan memantau laporan kerusakan.</p>
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div><label class="label">Nama lengkap</label><input name="name" value="{{ old('name') }}" class="input" required></div>
        <div><label class="label">Email</label><input type="email" name="email" value="{{ old('email') }}" class="input" required></div>
        <div><label class="label">No. HP (opsional)</label><input name="phone" value="{{ old('phone') }}" class="input"></div>
        <div><label class="label">Kata sandi (min. 8 karakter)</label><input type="password" name="password" class="input" required></div>
        <div><label class="label">Ulangi kata sandi</label><input type="password" name="password_confirmation" class="input" required></div>
        <button class="btn btn-primary w-full">Daftar</button>
    </form>
</div>
@endsection
