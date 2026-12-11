<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Murid;
use App\Models\PenilaianHarian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {

        $user = Auth::user();

        // Kunci kelas otomatis jika login sebagai Guru, atau baca filter jika Admin
        $kelasAktif = null;
        if ($user && $user->role === 'guru') {
            $kelasAktif = $user->kelas;
        } elseif ($request->filled('kelas')) {
            $kelasAktif = $request->kelas;
        }

        // 1. Statistik Murid (Total, Sudah Dinilai Bulan Ini, Belum Dinilai)
        $muridQuery = Murid::query();
        if ($kelasAktif) {
            $muridQuery->where('kelas', $kelasAktif);
        }

        $totalMurid = $muridQuery->count();

        $sudahDinilaiBulanIni = (clone $muridQuery)
            ->whereHas('penilaianHarians', function ($q) {
                $q->whereYear('tanggal_penilaian', now()->year)
                    ->whereMonth('tanggal_penilaian', now()->month);
            })
            ->count();

        $belumDinilai = max(0, $totalMurid - $sudahDinilaiBulanIni);

        // 2. Statistik Catatan Observasi
        $penilaianQuery = PenilaianHarian::query();
        if ($kelasAktif) {
            $penilaianQuery->whereHas('murid', function ($q) use ($kelasAktif) {
                $q->where('kelas', $kelasAktif);
            });
        }

        $totalPenilaian = $penilaianQuery->count();
        $penilaianBulanIni = (clone $penilaianQuery)
            ->whereYear('tanggal_penilaian', now()->year)
            ->whereMonth('tanggal_penilaian', now()->month)
            ->count();

        // 3. Progres Penilaian per Kelas
        $daftarKelas = $kelasAktif ? [$kelasAktif] : Kelas::daftarNama();
        $progresKelas = [];

        foreach ($daftarKelas as $namaKelas) {
            $jmlMuridKelas = Murid::where('kelas', $namaKelas)->count();
            $muridTerpantau = Murid::where('kelas', $namaKelas)
                ->whereHas('penilaianHarians', function ($q) {
                    $q->whereYear('tanggal_penilaian', now()->year)
                        ->whereMonth('tanggal_penilaian', now()->month);
                })
                ->count();

            $persen = $jmlMuridKelas > 0
                ? round(($muridTerpantau / $jmlMuridKelas) * 100)
                : 0;

            $progresKelas[] = [
                'nama'      => $namaKelas,
                'total'     => $jmlMuridKelas,
                'terpantau' => $muridTerpantau,
                'persen'    => $persen,
            ];
        }

        // 4. 4 Penilaian Terbaru
        $penilaianTerbaru = (clone $penilaianQuery)
            ->with(['murid', 'indikator.aspek'])
            ->orderByDesc('tanggal_penilaian')
            ->orderByDesc('id')
            ->take(4)
            ->get();

        return view('dashboard', compact(
            'kelasAktif',
            'totalMurid',
            'sudahDinilaiBulanIni',
            'belumDinilai',
            'totalPenilaian',
            'penilaianBulanIni',
            'progresKelas',
            'penilaianTerbaru'
        ));
    }
}
