<?php
// File: app/Http/Controllers/AdminProfileController.php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\InformasiAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class AdminProfileController extends Controller
{
    /**
     * Display admin profile
     */
    public function index()
    {
        $user = Auth::user();
        $informasiAdmin = InformasiAdmin::where('user_id', $user->id_user)->first();

        // Jika belum ada informasi admin, buat record kosong
        if (!$informasiAdmin) {
            $informasiAdmin = InformasiAdmin::create([
                'user_id' => $user->id_user,
                'jabatan' => 'Administrator PKL'
            ]);
        }

        // PERBAIKAN: Tambahkan login statistics dari model User
        $loginStats = [
            'total_login' => $user->total_login ?? 0,
            'formatted_total_login' => $user->formatted_total_login ?? '0 kali',
            'last_login_at' => $user->last_login_at,
            'formatted_last_login' => $user->formatted_last_login ?? 'Belum pernah login'
        ];

        // dd($loginStats);

        return view('admin.profile.index', compact('user', 'informasiAdmin', 'loginStats'));
    }

    /**
     * Show edit form
     */
    public function edit()
    {
        $user = Auth::user();
        $informasiAdmin = InformasiAdmin::where('user_id', $user->id_user)->first();

        if (!$informasiAdmin) {
            $informasiAdmin = InformasiAdmin::create([
                'user_id' => $user->id_user,
                'jabatan' => 'Administrator PKL'
            ]);
        }

        // TAMBAHAN: Sertakan login stats di form edit juga (optional)
        $loginStats = [
            'total_login' => $user->total_login ?? 0,
            'formatted_total_login' => $user->formatted_total_login ?? '0 kali',
            'last_login_at' => $user->last_login_at,
            'formatted_last_login' => $user->formatted_last_login ?? 'Belum pernah login'
        ];

        return view('admin.profile.edit', compact('user', 'informasiAdmin', 'loginStats'));
    }

    /**
     * Update admin profile
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('tabel_user', 'username')->ignore($user->id_user, 'id_user')
            ],
            'nama_lengkap' => 'required|string|max:100',
            'email' => 'nullable|email|max:100',
            'no_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:500',
            'tanggal_lahir' => 'nullable|date|before:today',
            'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan',
            'jabatan' => 'required|string|max:100',
            'bio' => 'nullable|string|max:1000',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        try {
            DB::beginTransaction();

            // Update username di tabel user
            $user->update([
                'username' => $request->username
            ]);

            // Update password jika diisi
            if ($request->filled('password')) {
                $user->update([
                    'password' => Hash::make($request->password)
                ]);
            }

            // Get atau create informasi admin
            $informasiAdmin = InformasiAdmin::where('user_id', $user->id_user)->first();
            if (!$informasiAdmin) {
                $informasiAdmin = new InformasiAdmin(['user_id' => $user->id_user]);
            }

            // Handle foto profil upload
            if ($request->hasFile('foto_profil')) {
                // Hapus foto lama jika ada
                if ($informasiAdmin->foto_profil) {
                    Storage::disk('public')->delete('admin/foto_profil/' . $informasiAdmin->foto_profil);
                }

                // Upload foto baru
                $foto = $request->file('foto_profil');
                $namaFoto = time() . '_' . $user->id_user . '.' . $foto->getClientOriginalExtension();
                $foto->storeAs('admin/foto_profil', $namaFoto, 'public');

                $informasiAdmin->foto_profil = $namaFoto;
            }

            // Update informasi admin
            $informasiAdmin->fill([
                'nama_lengkap' => $request->nama_lengkap,
                'email' => $request->email,
                'no_telepon' => $request->no_telepon,
                'alamat' => $request->alamat,
                'tanggal_lahir' => $request->tanggal_lahir,
                'jenis_kelamin' => $request->jenis_kelamin,
                'jabatan' => $request->jabatan,
                'bio' => $request->bio,
            ]);

            $informasiAdmin->save();

            DB::commit();

            return redirect()->route('admin.profile.index')
                           ->with('success', 'Profil berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->back()
                           ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                           ->withInput();
        }
    }

    /**
     * Remove profile photo
     */
    public function removePhoto()
    {
        $user = Auth::user();
        $informasiAdmin = InformasiAdmin::where('user_id', $user->id_user)->first();

        if ($informasiAdmin && $informasiAdmin->foto_profil) {
            // Hapus file foto
            Storage::disk('public')->delete('admin/foto_profil/' . $informasiAdmin->foto_profil);

            // Update database
            $informasiAdmin->update(['foto_profil' => null]);

            return redirect()->back()->with('success', 'Foto profil berhasil dihapus!');
        }

        return redirect()->back()->with('error', 'Tidak ada foto profil untuk dihapus!');
    }

    /**
     * Get profile data for AJAX
     */
    public function getProfileData()
    {
        $user = Auth::user();
        $informasiAdmin = InformasiAdmin::where('user_id', $user->id_user)->first();

        // PERBAIKAN: Sertakan login stats di response AJAX
        $loginStats = [
            'total_login' => $user->total_login ?? 0,
            'formatted_total_login' => $user->formatted_total_login ?? '0 kali',
            'last_login_at' => $user->last_login_at,
            'formatted_last_login' => $user->formatted_last_login ?? 'Belum pernah login'
        ];

        return response()->json([
            'user' => $user,
            'informasi_admin' => $informasiAdmin,
            'login_stats' => $loginStats
        ]);
    }
}
