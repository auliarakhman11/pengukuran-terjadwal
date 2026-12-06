<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SsoController extends Controller
{
    /**
     * Redirect pengguna ke halaman otorisasi Portal SSO.
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse
     */
    public function redirect()
    {
        return Socialite::driver('sso')->redirect();
    }

    /**
     * Menangani callback otorisasi dari Portal SSO.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function callback()
    {
        try {
            $ssoUser = Socialite::driver('sso')->user();
        } catch (Exception $e) {
            Log::error('SSO Callback Pengukuran Terjadwal Error: ' . $e->getMessage(), [
                'sso_base_url' => config('services.sso.base_url'),
                'sso_internal_url' => config('services.sso.internal_url'),
                'sso_resolve_ip' => config('services.sso.resolve_ip'),
            ]);
            return redirect(route('loginPage'))->with('error', 'Gagal otentikasi dengan Portal SSO: ' . $e->getMessage());
        }

        // Tangkap data user dari balikan Portal SSO
        $nip = $ssoUser->nip ?? ($ssoUser->user['nip'] ?? $ssoUser->getId());
        $name = $ssoUser->getName() ?? ($ssoUser->user['name'] ?? 'Pegawai');
        $username = $ssoUser->getNickname() ?? ($ssoUser->user['username'] ?? ($nip ?? 'user_sso'));
        $email = $ssoUser->getEmail() ?? ($ssoUser->user['email'] ?? null);

        // Cari user di tabel users lokal berdasarkan nip
        $user = User::where('nip', $nip)->first();

        // Fallback: Jika tidak ditemukan berdasarkan NIP, coba cari berdasarkan username
        if (!$user && $username) {
            $user = User::where('username', $username)->first();
            if ($user && empty($user->nip)) {
                $user->nip = $nip;
                $user->save();
            }
        }

        // Jika user belum ada di tabel users lokal (belum diberikan hak akses dari Portal SSO)
        if (!$user) {
            return redirect(route('loginPage'))->with('error', 'Akses tidak tersedia. Akun Anda belum diberikan izin akses ke aplikasi Pengukuran Terjadwal oleh Super User di Portal SSO.');
        } else {
            // Sinkronkan nama dan username dari SSO jika ada pembaruan di master SSO
            if ($user->name !== $name || $user->username !== $username) {
                $user->name = $name;
                $user->username = $username;
                $user->save();
            }
        }

        // Jika user ditemukan dan aktif == 1
        if ($user && $user->aktif == 1) {
            Auth::login($user);

            // Simpan session pengguna seperti login biasa
            session()->put('username', $user->username);
            session()->put('role_id', $user->role_id);
            session()->put('name', $user->name);

            return redirect(route('home'));
        }

        // Penanganan jika user ditemukan tetapi tidak aktif
        return redirect(route('loginPage'))->with('error', 'Akun Anda (' . ($user->name ?? '-') . ') dinonaktifkan di aplikasi Pengukuran Terjadwal.');
    }
}
