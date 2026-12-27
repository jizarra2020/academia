<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     * Redirige usuarios autenticados a su panel correspondiente según su rol.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::guard($guard)->user();

                // Redirigir según el rol del usuario
                if ($user->hasRole(['super-admin', 'admin'])) {
                    return redirect('/admin');
                } elseif ($user->hasRole('partner')) {
                    return redirect('/panel-socios');
                } else {
                    // student u otros roles
                    return redirect('/mi-cuenta');
                }
            }
        }

        return $next($request);
    }
}
