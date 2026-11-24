<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ?string $permission = null): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('login'))->with('error', 'Silakan masuk terlebih dahulu.');
        }

        if (! $user->canAccessAdmin()) {
            abort(403, 'Akses ditolak. Halaman ini hanya dapat diakses oleh Administrator atau staf berwenang.');
        }

        if ($permission && ! $user->hasPermission($permission)) {
            abort(403, "Akses ditolak. Anda tidak memiliki izin [{$permission}] untuk mengakses halaman ini.");
        }

        return $next($request);
    }
}
