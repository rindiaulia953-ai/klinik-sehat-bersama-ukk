<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PasienController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        
        // Fitur Pencarian (Nama atau NIK)
        $pasiens = Pasien::when($search, function ($query, $search) {
            return $query->where('nama', 'like', "%{$search}%")
                         ->orWhere('nik', 'like', "%{$search}%");
        })->orderBy('no_rm', 'asc')->get();

        return view('petugas.pasien-index', compact('pasiens', 'search'));
    }

    public function create()
    {
        return view('petugas.pasien-create');
    }

    public function store(Request $request)
    {
        // Validasi: NIK wajib 16 digit & belum terdaftar
        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'digits:16', 'unique:pasiens,nik'],
            'tanggal_lahir' => ['required', 'date'],
            'jenis_pasien' => ['required', 'in:umum,bpjs'],
        ], [
            'nik.digits' => 'NIK harus 16 digit angka.',
            'nik.unique' => 'NIK sudah terdaftar atas nama pasien lain.',
        ]);

        Pasien::create($request->all());

        return redirect()->route('petugas.dashboard')->with('success', 'Data pasien baru berhasil ditambahkan.');
    }

    public function edit(Pasien $pasien)
    {
        return view('petugas.pasien-edit', compact('pasien'));
    }

    public function update(Request $request, Pasien $pasien)
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'digits:16', Rule::unique('pasiens')->ignore($pasien->id)],
            'tanggal_lahir' => ['required', 'date'],
            'jenis_pasien' => ['required', 'in:umum,bpjs'],
        ], [
            'nik.digits' => 'NIK harus 16 digit angka.',
            'nik.unique' => 'NIK sudah terdaftar atas nama pasien lain.',
        ]);

        $pasien->update($request->all());

        return redirect()->route('petugas.dashboard')->with('success', 'Data pasien berhasil diubah.');
    }

    // Fitur Buat Akun Pasien (Untuk APK)
    public function buatAkun(Pasien $pasien)
    {
        if ($pasien->user_id) {
            return back()->with('error', 'Pasien ini sudah memiliki akun APK.');
        }

        $passwordSementara = 'pasien12345'; // Bisa disesuaikan

        DB::transaction(function () use ($pasien, $passwordSementara) {
            $user = User::create([
                'name' => $pasien->nama,
                'username' => $pasien->no_rm,
                'password' => Hash::make($passwordSementara),
                'role' => 'pasien',
                'is_active' => true,
                'must_change_password' => true, // Wajib ganti saat login pertama
            ]);

            $pasien->update(['user_id' => $user->id]);
        });

        return back()->with('success', "Akun pasien berhasil dibuat. Password sementara: {$passwordSementara}");
    }

    // Fitur Reset Password Pasien
    public function resetPassword(Pasien $pasien)
    {
        if (!$pasien->user_id) {
            return back()->with('error', 'Pasien belum memiliki akun APK.');
        }

        $passwordSementara = 'pasien12345';
        
        $user = $pasien->user;
        $user->update([
            'password' => Hash::make($passwordSementara),
            'must_change_password' => true,
        ]);
        $user->tokens()->delete();

        return back()->with('success', "Password akun pasien berhasil direset menjadi: {$passwordSementara}");
    }
}