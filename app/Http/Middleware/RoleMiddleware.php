<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /** Pakai di route: ->middleware('role:pengawas') atau 'role:dinas,admin'. */
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->is_active) {
            Auth::logout();

            return redirect()->route('login')->withErrors(['email' => 'Akun Anda sedang dinonaktifkan.']);
        }

        abort_unless($user->hasRole(...$roles), 403, 'Anda tidak punya akses ke halaman ini.');

        return $next($request);
    }
}
