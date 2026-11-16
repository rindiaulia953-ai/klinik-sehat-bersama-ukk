<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showForm()
    {
        if (auth()->check()) {
            return $this->redirectByRole();
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Cek aktif juga di query — bukan hanya di middleware
        $attempt = Auth::attempt([
            'username' => $data['username'],
            'password' => $data['password'],
            'is_active' => true,
        ]);

        if (!$attempt) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Username atau password salah, atau akun nonaktif.']);
        }

        $request->session()->regenerate();

        // Staf tidak diwajibkan ganti password — hanya pasien (APK)
        return $this->redirectByRole();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    protected function redirectByRole()
    {
        return match (auth()->user()->role) {
            'admin'   => redirect()->route('admin.dashboard'),
            'petugas' => redirect()->route('petugas.dashboard'),
            'dokter'  => redirect()->route('dokter.dashboard'),
            default   => abort(403, 'Role tidak dikenali di web.'),
        };
    }
}