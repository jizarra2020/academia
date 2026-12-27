<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PartnerAccess
{
    /**
     * Handle an incoming request.
     * Only allows access to users with 'partner', 'admin' or 'super-admin' roles.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->guest(route('login'));
        }
        if (! $request->user()->hasAnyRole(['super-admin', 'admin', 'partner'])) {
            return redirect()->route('affiliates')
                ->with('info', 'Para acceder al panel de socios necesitas ser afiliado aprobado o tener un plan VIP/Instructor.');
        }

        return $next($request);
    }
}
