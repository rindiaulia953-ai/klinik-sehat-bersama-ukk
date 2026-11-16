<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    // Tampilkan form
    public function edit()
    {
        return view('auth.change-password');
    }

    // Proses simpan password baru
    public function update(Request $request)
    {
        // Validasi
        $request->validate([
            'current_password' => ['required', 'current_password'], // Cek apakah password lama cocok
            'password' => ['required', 'confirmed', Password::min(8)], // Password baru minimal 8 karakter & harus cocok dengan konfirmasi
        ], [
            // Pesan error custom (opsional)
            'current_password.current_password' => 'Password lama salah.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.min' => 'Password baru minimal 8 karakter.',
        ]);

        // Update password user yang sedang login
        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password berhasil diubah.');
    }
}