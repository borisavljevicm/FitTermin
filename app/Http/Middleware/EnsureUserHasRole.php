<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Propušta zahtev samo ako prijavljeni korisnik ima traženu ulogu.
 * Upotreba u rutama: ->middleware('role:trainer')
 */
class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if ($request->user()?->role !== $role) {
            abort(403, 'Nemate pravo pristupa ovoj stranici.');
        }

        return $next($request);
    }
}
