@extends('layouts.app', ['title' => 'Masuk'])
@section('content')
<div class="max-w-md mx-auto card">
    <h1 class="text-xl font-bold mb-4">Masuk ke RoadResQ</h1>
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div><label class="label">Email</label><input type="email" name="email" value="{{ old('email') }}" class="input" required autofocus></div>
        <div><label class="label">Kata sandi</label><input type="password" name="password" class="input" required></div>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember"> Ingat saya</label>
        <button class="btn btn-primary w-full">Masuk</button>
    </form>
    <p class="text-sm text-slate-600 mt-4">Belum punya akun? <a href="{{ route('register') }}" class="text-orange-700 underline">Daftar sebagai masyarakat</a></p>
</div>
@endsection
