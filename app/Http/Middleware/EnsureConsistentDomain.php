<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureConsistentDomain
{
    /**
     * Pastikan akses lokal konsisten menggunakan hostname 'localhost'
     * agar session cookie SSO tidak hilang akibat perbedaan origin (127.0.0.1 vs localhost).
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $configuredHost = parse_url(config('app.url'), PHP_URL_HOST);

        // Jika APP_URL menggunakan localhost dan browser mengakses via 127.0.0.1
        if ($configuredHost === 'localhost' && $request->getHost() === '127.0.0.1') {
            $port = $request->getPort();
            $portSuffix = ($port && !in_array($port, [80, 443])) ? ':' . $port : '';
            $targetUrl = $request->getScheme() . '://localhost' . $portSuffix . $request->getRequestUri();

            return redirect()->to($targetUrl);
        }

        return $next($request);
    }
}
