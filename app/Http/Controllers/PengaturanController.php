<?php

namespace App\Http\Controllers;

use App\Models\SekolahProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class PengaturanController extends Controller
{
    public function index()
    {
        $profil = SekolahProfile::current();
        $users = User::orderBy('role')->orderBy('name')->get();

        return view('pengaturan.index', compact('profil', 'users'));
    }

    public function updateProfil(Request $request)
    {
        $validated = $request->validate([
            'nama_sekolah'       => 'required|string|max:150',
            'npsn'               => 'nullable|string|max:30',
            'email'              => 'nullable|email|max:150',
            'telepon'            => 'nullable|string|max:30',
            'alamat'             => 'nullable|string|max:500',
            'kepala_sekolah'     => 'nullable|string|max:150',
            'tahun_ajaran'       => 'nullable|string|max:20',
            'gambar_login'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hapus_gambar_login' => 'nullable|boolean',
        ]);

        $profil = SekolahProfile::first();
        $hasGambarColumn = Schema::hasColumn('sekolah_profiles', 'gambar_login');

        unset($validated['gambar_login'], $validated['hapus_gambar_login']);

        if ($hasGambarColumn) {
            $currentImage = $profil?->gambar_login;

            if ($request->boolean('hapus_gambar_login') && $currentImage) {
                Storage::disk('public')->delete($currentImage);
                $validated['gambar_login'] = null;
            }

            if ($request->hasFile('gambar_login')) {
                if ($currentImage) {
                    Storage::disk('public')->delete($currentImage);
                }
                $validated['gambar_login'] = $request->file('gambar_login')->store('sekolah', 'public');
            }
        }

        if ($profil) {
            $profil->update($validated);
        } else {
            SekolahProfile::create($validated);
        }

        return redirect()->route('pengaturan.index')
            ->with('success', 'Profil sekolah berhasil diperbarui!');
    }
}
