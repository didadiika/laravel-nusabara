<?php

namespace App\Http\Middleware;

use App\Models\LoginModel;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pengganti BaseController CodeIgniter: bila masa berlaku (account.subscribe_expired)
 * sudah habis, session dihapus sehingga user keluar pada halaman berikutnya.
 */
class CekMasaBerlaku
{
    public function handle(Request $request, Closure $next): Response
    {
        $masa_berlaku = null;
        foreach ((new LoginModel)->periksa_hosting() as $r) {
            $masa_berlaku = $r->subscribe_expired;
        }
        $request->attributes->set('masa_berlaku', $masa_berlaku);

        $sisa = strtotime((string) $masa_berlaku) - time();
        $hari = ceil($sisa / (24 * 60 * 60));

        $response = $next($request);

        if ($hari <= 0) {
            $request->session()->invalidate();
        }

        return $response;
    }
}
