<?php

namespace App\Http\Controllers;

use App\Models\Indikator;
use App\Models\Kelas;
use App\Models\Murid;
use App\Models\PenilaianHarian;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnalitikController extends Controller
{
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->role === 'guru') {
            $kelasAktif = $user->kelas;
        } else {
            $kelasAktif = $request->query('kelas', '');
        }

        $skorMap = ['BB' => 25, 'MB' => 50, 'BSH' => 75, 'BSB' => 100];

        // Query dasar penilaian
        $penilaianQuery = PenilaianHarian::with(['murid', 'indikator.aspek']);
        if ($kelasAktif) {
            $penilaianQuery->whereHas('murid', fn($q) => $q->where('kelas', $kelasAktif));
        }
        $semuaPenilaian = $penilaianQuery->get();

        // Query dasar murid
        $muridQuery = Murid::query();
        if ($kelasAktif) {
            $muridQuery->where('kelas', $kelasAktif);
        }
        $totalMurid = $muridQuery->count();
        $muridTerpantau = (clone $muridQuery)->whereHas('penilaianHarians')->count();

        // 1. 4 KPI Utama
        $totalObservasi = $semuaPenilaian->count();
        $jumlahOptimal = $semuaPenilaian->whereIn('skala_penilaian', ['BSH', 'BSB'])->count();
        $rataOptimal = $totalObservasi > 0 ? round(($jumlahOptimal / $totalObservasi) * 100) : 0;
        $persenPartisipasi = $totalMurid > 0 ? round(($muridTerpantau / $totalMurid) * 100) : 0;

        // 2. Tren Capaian 6 Bulan Terakhir
        $trenLabels = [];
        $trenValues = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $trenLabels[] = $date->translatedFormat('M Y');

            $bulanan = $semuaPenilaian->filter(function ($item) use ($date) {
                $tgl = Carbon::parse($item->tanggal_penilaian);
                return $tgl->year === $date->year && $tgl->month === $date->month;
            });

            if ($bulanan->count() > 0) {
                $opt = $bulanan->whereIn('skala_penilaian', ['BSH', 'BSB'])->count();
                $trenValues[] = round(($opt / $bulanan->count()) * 100);
            } else {
                $trenValues[] = 0;
            }
        }

        // 3. Capaian per Aspek (lewat relasi Indikator->aspek)
        $groupedByAspek = Indikator::with('aspek')->get()->groupBy(function ($ind) {
            return $ind->aspek->nama_aspek ?? 'Aspek Umum';
        });

        $capaianAspek = [];

        foreach ($groupedByAspek as $namaAspek => $listIndikator) {
            $indikatorIds = $listIndikator->pluck('id');
            $nilaiAspek = $semuaPenilaian->whereIn('indikator_id', $indikatorIds);

            $persen = $nilaiAspek->count() > 0
                ? round($nilaiAspek->avg(fn($n) => $skorMap[$n->skala_penilaian] ?? 0))
                : 0;

            $capaianAspek[] = [
                'nama'   => $namaAspek,
                'jumlah' => $nilaiAspek->count(),
                'persen' => $persen,
            ];
        }

        // Urutkan aspek dari persentase tertinggi
        $aspekSorted = collect($capaianAspek)->sortByDesc('persen')->values();
        $aspekTertinggi = $aspekSorted->where('jumlah', '>', 0)->first();
        $aspekPerluPerhatian = $aspekSorted->where('jumlah', '>', 0)->last();

        // 4. Perbandingan Antar Kelas
        $daftarKelas = $kelasAktif ? [$kelasAktif] : Kelas::daftarNama();
        $perbandinganKelas = [];

        foreach ($daftarKelas as $namaKelas) {
            $nilaiKelas = PenilaianHarian::whereHas('murid', fn($q) => $q->where('kelas', $namaKelas))->get();
            $optKelas = $nilaiKelas->whereIn('skala_penilaian', ['BSH', 'BSB'])->count();
            $persenKelas = $nilaiKelas->count() > 0 ? round(($optKelas / $nilaiKelas->count()) * 100) : 0;

            $perbandinganKelas[] = [
                'nama'      => $namaKelas,
                'observasi' => $nilaiKelas->count(),
                'persen'    => $persenKelas,
            ];
        }

        // 5. Hitung murid dengan catatan BB
        $muridPerluBimbingan = (clone $muridQuery)
            ->whereHas('penilaianHarians', fn($q) => $q->where('skala_penilaian', 'BB'))
            ->count();

        return view('analitik.index', compact(
            'kelasAktif',
            'rataOptimal',
            'muridTerpantau',
            'totalMurid',
            'persenPartisipasi',
            'totalObservasi',
            'trenLabels',
            'trenValues',
            'capaianAspek',
            'perbandinganKelas',
            'aspekTertinggi',
            'aspekPerluPerhatian',
            'muridPerluBimbingan'
        ));
    }
}
