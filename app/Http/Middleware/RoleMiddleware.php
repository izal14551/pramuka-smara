<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (! auth()->check()) {
            abort(403, 'Silakan login terlebih dahulu.');
        }

        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | ADMIN
        |--------------------------------------------------------------------------
        */

        if (in_array('admin', $roles)) {

            if (! $user->isAdmin()) {
                abort(403, 'Anda tidak memiliki hak akses.');
            }

            return $next($request);
        }

        /*
        |--------------------------------------------------------------------------
        | PENGURUS
        |--------------------------------------------------------------------------
        */

        if (in_array('pengurus', $roles)) {

            if (! $user->isPengurus()) {
                abort(403, 'Anda tidak memiliki hak akses.');
            }

            return $next($request);
        }

        /*
        |--------------------------------------------------------------------------
        | ROLE KHUSUS
        |--------------------------------------------------------------------------
        */

        $roles = array_map('strtolower', $roles);

        if (! in_array(strtolower($user->role), $roles)) {
            abort(403, 'Anda tidak memiliki hak akses.');
        }

        return $next($request);
    }
}
