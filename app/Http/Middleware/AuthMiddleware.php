<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class AuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$levels): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu');
        }

        // Check level user jika dispesifikasi
        if (!empty($levels)) {
            $userLevel = Auth::user()->level;
            if (!in_array($userLevel, $levels)) {
                return redirect()->route('dashboard')
                    ->with('error', 'Anda tidak memiliki akses ke halaman ini');
            }
        }

        return $next($request);
    }

    /**
     * Handle session login count untuk mengatasi masalah session tersimpan
     */
    private function handleSessionLoginCount(Request $request)
    {
        $user = Auth::user();

        // Key untuk tracking apakah session ini sudah di-count
        $sessionLoginKey = 'login_counted_for_user_' . $user->getKey();

        // Jika belum di-count untuk session ini, dan ini bukan request AJAX/API
        if (!Session::has($sessionLoginKey) && !$request->ajax() && !$request->expectsJson()) {
            // Pastikan ini bukan halaman login atau logout
            $currentRoute = $request->route() ? $request->route()->getName() : '';
            $excludedRoutes = ['login', 'login.post', 'logout', 'register', 'register.post'];

            if (!in_array($currentRoute, $excludedRoutes)) {
                // Check apakah last_login_at user lebih dari 30 menit yang lalu
                // atau belum pernah login (untuk handle session lama)
                $shouldCount = false;

                if (!$user->last_login_at) {
                    // Jika belum pernah ada record login, count
                    $shouldCount = true;
                } else {
                    // Jika last login lebih dari 30 menit yang lalu, anggap sebagai session baru
                    $timeDifference = now()->diffInMinutes($user->last_login_at);
                    if ($timeDifference > 30) {
                        $shouldCount = true;
                    }
                }

                if ($shouldCount) {
                    // Increment login count
                    $user->incrementLoginCount();

                    // Set flag bahwa session ini sudah di-count
                    Session::put($sessionLoginKey, true);

                    // Optional: Set session timeout untuk menghapus flag
                    Session::put($sessionLoginKey . '_timestamp', now()->timestamp);
                }
            }
        }
    }
}
