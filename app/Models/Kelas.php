<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $guarded = ['id'];

    /**
     * Ambil daftar nama kelompok belajar aktif dari tabel kelas (fallback ke daftar standar).
     *
     * @return array<int, string>
     */
    public static function daftarNama(): array
    {
        if (Schema::hasTable('kelas') && Schema::hasColumn('kelas', 'nama_kelas')) {
            $list = self::orderBy('nama_kelas')->pluck('nama_kelas')->all();
            if (!empty($list)) {
                return $list;
            }
        }

        return ['Kelas A', 'Kelas B', 'Kelas C'];
    }
}
