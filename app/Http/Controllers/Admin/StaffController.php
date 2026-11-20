<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class StaffController extends Controller
{
    public function index()
    {
        $staff = User::with('poli')->whereIn('role', ['petugas', 'dokter'])->get();
        return view('admin.dashboard', compact('staff'));
    }

    public function create()
    {
        // Ambil data poli untuk dropdown (hanya dibutuhkan jika peran = dokter)
        $polis = Poli::all();
        return view('admin.staff-create', compact('polis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users'],
            'role' => ['required', 'in:petugas,dokter'],
            'poli_id' => ['nullable', 'required_if:role,dokter', 'exists:polis,id'],
            'password' => ['required', 'string', 'min:8'], // Aturan soal: min 8 karakter
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'role' => $request->role,
            'poli_id' => $request->role === 'dokter' ? $request->poli_id : null,
            'password' => Hash::make($request->password),
            'is_active' => true,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Akun staf berhasil ditambahkan.');
    }

        // 1. Tampilkan form ubah
    public function edit(User $user)
    {
            abort_unless(in_array($user->role, ['petugas', 'dokter'], true), 404);

        $polis = Poli::all();
        return view('admin.staff-edit', compact('user', 'polis'));
    }

    // 2. Simpan perubahan data
    public function update(Request $request, User $user)
    {
            abort_unless(in_array($user->role, ['petugas', 'dokter'], true), 404);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', \Illuminate\Validation\Rule::unique('users')->ignore($user->id)],
            'role' => ['required', 'in:petugas,dokter'],
            'poli_id' => ['nullable', 'required_if:role,dokter', 'exists:polis,id'],
        ]);

        $user->update([
            'name' => $request->name,
            'username' => $request->username,
            'role' => $request->role,
            'poli_id' => $request->role === 'dokter' ? $request->poli_id : null,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Data akun berhasil diubah.');
    }

    // 3. Reset Password
    public function resetPassword(Request $request, User $user)
    {
        abort_unless(in_array($user->role, ['petugas', 'dokter'], true), 404);

        $request->validate([
            'password' => ['required', 'string', 'min:8'],
        ]);

        $user->update([
            'password' => Hash::make($request->password)
        ]);
        $user->tokens()->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Password berhasil direset.');
    }

    // 4. Nonaktifkan Akun
    public function deactivate(User $user)
    {
        abort_unless(in_array($user->role, ['petugas', 'dokter'], true), 404);

        // Mencegah admin menonaktifkan dirinya sendiri
        if ($user->id === auth()->id()) {
            return back()->withErrors(['msg' => 'Anda tidak dapat menonaktifkan akun sendiri.']);
        }

        $user->update(['is_active' => false]);
        $user->tokens()->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Akun berhasil dinonaktifkan.');
    }
}