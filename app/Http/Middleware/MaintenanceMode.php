<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * MaintenanceMode — blokir akses publik kalau setting `maintenance_mode` = 1.
 * Admin tetap bisa akses (untuk fix atau monitor).
 * Auth pages (login/logout) tetap accessible.
 */
class MaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        $isMaintenance = (int) Setting::get('maintenance_mode', 0) === 1;

        if (!$isMaintenance) {
            return $next($request);
        }

        // Admin tetap bisa akses semua
        if (Auth::check() && Auth::user()->isAdmin()) {
            return $next($request);
        }

        // Auth routes tetap bisa diakses (login bisa untuk admin masuk)
        $allowedRoutes = ['login', 'logout', 'admin.*'];
        $current = $request->route()?->getName();
        foreach ($allowedRoutes as $pattern) {
            if ($current && fnmatch($pattern, $current)) {
                return $next($request);
            }
        }

        // Kalau request ke /masuk atau /keluar (route URL)
        if ($request->is('masuk') || $request->is('keluar') || $request->is('admin/*')) {
            return $next($request);
        }

        // Tampilkan halaman maintenance
        $message = Setting::get('maintenance_message', 'Website sedang dalam pemeliharaan. Mohon coba lagi dalam beberapa saat.');
        return response(view('errors.maintenance', compact('message')), 503);
    }
}
