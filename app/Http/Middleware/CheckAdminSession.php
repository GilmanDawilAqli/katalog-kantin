<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminSession
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $batasWaktuDetik = 4 * 60 * 60; // 4 jam (14.400 detik)
            $waktuLogin = session('admin_logged_in_at');

            // Jika waktu login tidak tercatat atau sudah melewati 4 jam
            if (!$waktuLogin || (now()->timestamp - $waktuLogin) >= $batasWaktuDetik) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->with('session_expired', 'Sesi login admin telah berakhir. Silakan masuk kembali.');
            }
        }

        return $next($request);
    }
}