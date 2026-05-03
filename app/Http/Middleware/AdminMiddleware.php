<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $activeRole = $request->session()->get('active_role', $user?->is_admin ? 'admin' : 'pegawai');

        if (! $user || ! $user->is_admin || $activeRole !== 'admin') {
            abort(403);
        }

        return $next($request);
    }
}

