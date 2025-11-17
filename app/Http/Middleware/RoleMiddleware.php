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
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            return redirect('/')->withErrors(['message' => 'Vous devez être connecté.']);
        }

        $user = Auth::user();

        if ($user->role !== $role) {
            return redirect('/dashboard')->withErrors(['message' => 'Accès non autorisé.']);
        }

        return $next($request);
    }
}
