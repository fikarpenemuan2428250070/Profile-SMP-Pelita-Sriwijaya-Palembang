<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_if($request->user()?->role !== 'admin', 403, 'Akses terbatas hanya untuk Admin Utama.');

        return $next($request);
    }
}