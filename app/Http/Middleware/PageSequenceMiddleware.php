<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log; // Pastikan Log diimpor
use Symfony\Component\HttpFoundation\Response;

class PageSequenceMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Dapatkan rute saat ini
        $currentRoute = $request->route()->getName();

        // Definisikan urutan halaman
        $pageSequence = ['index', 'motor', 'costumer'];

        // Cek posisi rute saat ini dalam urutan
        $currentRouteIndex = array_search($currentRoute, $pageSequence);

        // Ambil progress terakhir dari session
        $lastAccessedPageIndex = Session::get('last_accessed_page_index', -1);

        // Debugging - Tambahkan log untuk memverifikasi urutan
        Log::info('Current Route: ' . $currentRoute);
        Log::info('Current Route Index: ' . $currentRouteIndex);
        Log::info('Last Accessed Page Index: ' . $lastAccessedPageIndex);

        // Validasi urutan halaman
        if ($currentRouteIndex > $lastAccessedPageIndex + 1) {
            // Jika mencoba mengakses halaman di luar urutan, redirect ke halaman terakhir yang sah
            if ($lastAccessedPageIndex >= 0) {
                $lastValidRoute = $pageSequence[$lastAccessedPageIndex];
                Log::info('Redirecting to: ' . $lastValidRoute);
                return redirect()->route($lastValidRoute)->with('error', 'Anda harus mengakses halaman secara berurutan');
            }
            
            // Jika belum pernah mengakses halaman sama sekali, redirect ke index
            return redirect()->route('index');
        }

        // Update progress terakhir di session
        Session::put('last_accessed_page_index', $currentRouteIndex);
        
        // Debugging - Log progress yang diperbarui
        Log::info('Updated last accessed page index: ' . $currentRouteIndex);

        return $next($request);
    }
}