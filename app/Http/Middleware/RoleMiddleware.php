<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect('login');
        }

        if (!auth()->user()->isAdmin() && $role === 'admin') {
            abort(403, 'Unauthorized action.');
        }

        if (!auth()->user()->isSiswa() && $role === 'siswa') {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}


