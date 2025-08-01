<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // Perbaiki logika pengalihan berdasarkan guard yang aktif
                if ($guard === 'admin') {
                    // Jika admin, arahkan ke dashboard admin
                    return redirect(RouteServiceProvider::ADMIN_DASHBOARD);
                } elseif ($guard === 'pelanggan') {
                    // Jika pelanggan, arahkan ke dashboard pelanggan
                    return redirect(RouteServiceProvider::PELANGGAN_DASHBOARD);
                }
                // Jika guard lain, arahkan ke HOME default
                return redirect(RouteServiceProvider::HOME);
            }
        }

        return $next($request);
    }
}