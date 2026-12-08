<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->input('role'), fn ($q, $r) => $q->where('role', $r))
            ->when($request->input('q'), fn ($q, $s) => $q->where(fn ($w) => $w
                ->whereRaw('LOWER(name) LIKE ?', ['%'.mb_strtolower($s).'%'])
                ->orWhereRaw('LOWER(email) LIKE ?', ['%'.mb_strtolower($s).'%'])))
            ->orderBy('role')->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.users', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => ['required', Password::min(8)],
        ]);
        User::create($data + ['is_active' => true]);

        return back()->with('success', 'Akun '.$data['name'].' berhasil dibuat.');
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'is_active' => ['required', 'boolean'],
        ]);

        if ($user->id === $request->user()->id && ($data['role'] !== 'admin' || ! $data['is_active'])) {
            return back()->withErrors(['role' => 'Anda tidak bisa menurunkan role atau menonaktifkan akun sendiri.']);
        }

        // kalau pengawas diganti role / dinonaktifkan, penugasan aktifnya diakhiri biar tidak menggantung
        if ($user->role === 'pengawas' && ($data['role'] !== 'pengawas' || ! $data['is_active'])) {
            $user->activeAssignments()->update(['ended_at' => now(), 'ended_by' => $request->user()->id]);
        }

        $user->update($data);

        return back()->with('success', 'Data akun '.$user->name.' diperbarui.');
    }
}
