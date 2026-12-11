<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Murid;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin & Guru Kelas A, B, C (Bu Erna, Bu Irma, Bu Ida)
        $this->call(UserSeeder::class);

        // 2. Master Kelas PAUD
        if (Schema::hasTable('kelas') && Schema::hasColumn('kelas', 'nama_kelas')) {
            $daftarKelas = [
                ['nama_kelas' => 'Kelas A', 'rentang_usia' => '3-4 Tahun', 'kapasitas' => 20, 'wali_kelas' => 'Bu Erna, S.Pd'],
                ['nama_kelas' => 'Kelas B', 'rentang_usia' => '4-5 Tahun', 'kapasitas' => 20, 'wali_kelas' => 'Bu Irma, S.Pd'],
                ['nama_kelas' => 'Kelas C', 'rentang_usia' => '5-6 Tahun', 'kapasitas' => 20, 'wali_kelas' => 'Bu Ida, S.Pd'],
            ];

            foreach ($daftarKelas as $k) {
                Kelas::updateOrCreate(['nama_kelas' => $k['nama_kelas']], $k);
            }
        }

        // 3. Data Contoh Murid Kelas A, B, & C
        Murid::updateOrCreate(
            ['nama_lengkap' => 'Ahmad Fauzi'],
            [
                'nisn'           => '0091234567',
                'jenis_kelamin'  => 'L',
                'tanggal_lahir'  => '2021-05-12',
                'kelas'          => 'Kelas A',
                'nama_orang_tua' => 'Budi Santoso',
                'alamat'         => 'Jl. Merdeka No. 10',
            ]
        );

        Murid::updateOrCreate(
            ['nama_lengkap' => 'Siti Nurhaliza'],
            [
                'nisn'           => '0097654321',
                'jenis_kelamin'  => 'P',
                'tanggal_lahir'  => '2021-08-20',
                'kelas'          => 'Kelas A',
                'nama_orang_tua' => 'Hasan Basri',
                'alamat'         => 'Jl. Mawar No. 5',
            ]
        );

        Murid::updateOrCreate(
            ['nama_lengkap' => 'Zahra Nur Hasanah'],
            [
                'nisn'           => '0093498181',
                'jenis_kelamin'  => 'P',
                'tanggal_lahir'  => '2020-10-01',
                'kelas'          => 'Kelas B',
                'nama_orang_tua' => 'Komar',
                'alamat'         => 'Babakan Jawa',
            ]
        );

        Murid::updateOrCreate(
            ['nama_lengkap' => 'Bintang Ramadhan'],
            [
                'nisn'           => '0098877665',
                'jenis_kelamin'  => 'L',
                'tanggal_lahir'  => '2020-04-15',
                'kelas'          => 'Kelas B',
                'nama_orang_tua' => 'Rahmat',
                'alamat'         => 'Jl. Kenanga No. 12',
            ]
        );

        Murid::updateOrCreate(
            ['nama_lengkap' => 'Nadia Azzahra'],
            [
                'nisn'           => '0095544332',
                'jenis_kelamin'  => 'P',
                'tanggal_lahir'  => '2019-09-18',
                'kelas'          => 'Kelas C',
                'nama_orang_tua' => 'Hendra Wijaya',
                'alamat'         => 'Jl. Melati No. 8',
            ]
        );

        // 4. Master 6 Aspek & Indikator Perkembangan PAUD
        $this->call(AspekDanIndikatorSeeder::class);
    }
}
