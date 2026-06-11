<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        if (session()->has('siswa_nis')) {
            return redirect()->route('portal.dashboard');
        }

        return view('auth.login');
    }

    public function loginStaff(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors(['login' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function loginSiswa(Request $request)
    {
        $data = $request->validate([
            'nis' => ['required', 'string'],
            'tanggal_lahir' => ['required', 'date'],
        ]);

        $siswa = Siswa::with('kelas')
            ->where('nis', $data['nis'])
            ->whereDate('tanggal_lahir', $data['tanggal_lahir'])
            ->first();

        if (! $siswa) {
            return back()->withErrors(['login' => 'NIS atau tanggal lahir salah.'])->onlyInput('nis');
        }

        Auth::logout();
        $request->session()->regenerate();
        session([
            'siswa_nis' => $siswa->nis,
            'siswa_nama' => $siswa->nama_lengkap,
        ]);

        return redirect()->route('portal.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->forget(['siswa_nis', 'siswa_nama']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda berhasil keluar.');
    }
}
