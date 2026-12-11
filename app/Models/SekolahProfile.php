<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class SekolahProfile extends Model
{
    protected $fillable = [
        'nama_sekolah',
        'npsn',
        'email',
        'telepon',
        'alamat',
        'kepala_sekolah',
        'tahun_ajaran',
        'gambar_login',
    ];

    public static function current(): self
    {
        if (Schema::hasTable('sekolah_profiles')) {
            $profil = self::first();
            if ($profil) {
                return $profil;
            }
        }

        return new self([
            'nama_sekolah'   => 'PAUD Tumbuh Kembang',
            'npsn'           => '20261234',
            'email'          => 'info@paudtumbuhkembang.sch.id',
            'telepon'        => '(0251) 8321456',
            'alamat'         => 'Jl. Pendidikan Anak No. 12, Bogor',
            'kepala_sekolah' => 'Hj. Siti Aminah, S.Pd.AUD',
            'tahun_ajaran'   => now()->year . '/' . (now()->year + 1),
            'gambar_login'   => null,
        ]);
    }

    /**
     * Resolve URL gambar panel kiri halaman login (upload sekolah atau ilustrasi bawaan).
     */
    public function loginImageUrl(): ?string
    {
        if (!empty($this->gambar_login) && Storage::disk('public')->exists($this->gambar_login)) {
            return asset('storage/' . $this->gambar_login);
        }

        foreach (['images/login-paud.png', 'images/login-paud.jpg', 'images/login-paud.webp'] as $fallback) {
            if (file_exists(public_path($fallback))) {
                return asset($fallback);
            }
        }

        return null;
    }

    public function hasCustomLoginImage(): bool
    {
        return !empty($this->gambar_login) && Storage::disk('public')->exists($this->gambar_login);
    }
}
