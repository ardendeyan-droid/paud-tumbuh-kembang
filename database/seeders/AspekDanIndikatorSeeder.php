<?php

namespace Database\Seeders;

use App\Models\AspekPerkembangan;
use App\Models\Indikator;
use Illuminate\Database\Seeder;

class AspekDanIndikatorSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Nilai Agama dan Moral' => [
                ['kode' => 'NAM-01', 'deskripsi' => 'Terbiasa mengucap doa sebelum dan sesudah kegiatan'],
                ['kode' => 'NAM-02', 'deskripsi' => 'Mengenal dan meniru gerakan ibadah sederhana'],
            ],
            'Fisik Motorik' => [
                ['kode' => 'FM-01', 'deskripsi' => 'Mampu melompat dan menjaga keseimbangan tubuh'],
                ['kode' => 'FM-02', 'deskripsi' => 'Menggambar garis lurus, lengkung, dan lingkaran'],
            ],
            'Kognitif' => [
                ['kode' => 'KOG-01', 'deskripsi' => 'Mengenal bentuk geometri dasar dan warna primer'],
                ['kode' => 'KOG-02', 'deskripsi' => 'Membilang atau menghitung benda 1 sampai 10'],
            ],
            'Bahasa' => [
                ['kode' => 'BHS-01', 'deskripsi' => 'Menjawab pertanyaan sederhana dengan kalimat runtut'],
                ['kode' => 'BHS-02', 'deskripsi' => 'Menceritakan kembali pengalaman atau isi gambar sederhana'],
            ],
            'Sosial Emosional' => [
                ['kode' => 'SOSEM-01', 'deskripsi' => 'Mau berbagi dan bermain antusias bersama teman'],
                ['kode' => 'SOSEM-02', 'deskripsi' => 'Menunggu giliran dan menaati aturan bermain di kelas'],
            ],
            'Seni' => [
                ['kode' => 'SEN-01', 'deskripsi' => 'Membuat karya seni atau kolase dengan beragam bahan dan warna'],
                ['kode' => 'SEN-02', 'deskripsi' => 'Menyanyikan lagu anak sederhana sesuai irama'],
            ],
        ];

        foreach ($data as $namaAspek => $indikators) {
            $aspek = AspekPerkembangan::firstOrCreate(['nama_aspek' => $namaAspek]);

            foreach ($indikators as $ind) {
                Indikator::updateOrCreate(
                    ['kode_indikator' => $ind['kode']],
                    [
                        'aspek_id'            => $aspek->id,
                        'deskripsi_indikator' => $ind['deskripsi'],
                        'kelompok_usia'       => '4-5 Tahun',
                    ]
                );
            }
        }
    }
}
