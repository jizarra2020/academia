<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAccess
{
    /**
     * Handle an incoming request.
     * Only allows access to users with 'super-admin' or 'admin' roles.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->guest(route('login'));
        }

        // Auto-Restore Admin Session Logic
        // If user is impersonated (has impersonator_id in session) and tries to access admin panel
        if (session()->has('impersonator_id')) {
            $adminId = session('impersonator_id');
            $adminCandidate = User::find($adminId);

            if ($adminCandidate && $adminCandidate->hasAnyRole(['super-admin', 'admin'])) {
                // Restore admin session
                auth()->logout(); // Destroy user session
                auth()->login($adminCandidate); // Login as admin
                session()->forget('impersonator_id'); // Clear flag

                // Allow request to proceed as admin (or could redirect to refresh state properly)
                return $next($request);
            }
        }

        if (! $request->user()->hasAnyRole(['super-admin', 'admin'])) {
            return redirect()->route('home')->with('error', 'No tienes permisos para acceder al panel de administración.');
        }

        return $next($request);
    }
}
