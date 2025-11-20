<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * @param array<string> $roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userRole = Auth::user()->role ?? null;
        if ($userRole === null || (count($roles) > 0 && !in_array($userRole, $roles, true))) {
            return redirect()->route('dashboard')->with('error', 'Anda tidak punya akses ke menu tersebut.');
        }

        return $next($request);
    }
}


