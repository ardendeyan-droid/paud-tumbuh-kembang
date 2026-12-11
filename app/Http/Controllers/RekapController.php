<?php

namespace App\Http\Controllers;

use App\Models\Murid;
use App\Models\PenilaianHarian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $bulan = (int) $request->query('bulan', now()->month);
        $tahun = (int) $request->query('tahun', now()->year);

        if ($user->role === 'guru') {
            $kelasAktif = $user->kelas;
        } else {
            $kelasAktif = $request->query('kelas', '');
        }

        $muridQuery = Murid::query()->orderBy('kelas')->orderBy('nama_lengkap');
        if ($kelasAktif) {
            $muridQuery->where('kelas', $kelasAktif);
        }

        $murids = $muridQuery->with(['penilaianHarians' => function ($q) use ($bulan, $tahun) {
            $q->whereMonth('tanggal_penilaian', $bulan)
              ->whereYear('tanggal_penilaian', $tahun)
              ->with('indikator.aspek');
        }])->get();

        $rekapData = [];
        $totalMuridDinilai = 0;
        $totalSemuaNilai = 0;
        $totalNilaiOptimal = 0;
        $perluPendampingan = 0;
        $aspekCounter = [];

        foreach ($murids as $murid) {
            $list = $murid->penilaianHarians;
            $bb  = $list->where('skala_penilaian', 'BB')->count();
            $mb  = $list->where('skala_penilaian', 'MB')->count();
            $bsh = $list->where('skala_penilaian', 'BSH')->count();
            $bsb = $list->where('skala_penilaian', 'BSB')->count();
            $total = $list->count();

            if ($total > 0) {
                $totalMuridDinilai++;
            }

            $totalSemuaNilai += $total;
            $totalNilaiOptimal += ($bsh + $bsb);

            if ($bb > 0) {
                $perluPendampingan++;
            }

            foreach ($list as $item) {
                $namaAspek = $item->indikator?->aspek?->nama_aspek ?? 'Umum';
                $aspekCounter[$namaAspek] = ($aspekCounter[$namaAspek] ?? 0) + 1;
            }

            // Tentukan capaian dominan
            $dominan = '-';
            if ($total > 0) {
                $counts = ['BSB' => $bsb, 'BSH' => $bsh, 'MB' => $mb, 'BB' => $bb];
                arsort($counts);
                $dominan = array_key_first($counts);
            }

            $persenOptimal = $total > 0 ? round((($bsh + $bsb) / $total) * 100) : 0;

            $rekapData[] = [
                'murid'          => $murid,
                'bb'             => $bb,
                'mb'             => $mb,
                'bsh'            => $bsh,
                'bsb'            => $bsb,
                'total'          => $total,
                'dominan'        => $dominan,
                'persen_optimal' => $persenOptimal,
            ];
        }

        $persenDinilai = $murids->count() > 0 ? round(($totalMuridDinilai / $murids->count()) * 100) : 0;
        $rataRataOptimal = $totalSemuaNilai > 0 ? round(($totalNilaiOptimal / $totalSemuaNilai) * 100) : 0;

        arsort($aspekCounter);
        $aspekTeraktif = !empty($aspekCounter) ? array_key_first($aspekCounter) : '-';

        return view('rekap.index', compact(
            'rekapData',
            'bulan',
            'tahun',
            'kelasAktif',
            'persenDinilai',
            'rataRataOptimal',
            'aspekTeraktif',
            'perluPendampingan'
        ));
    }

    public function exportCsv(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $bulan = (int) $request->query('bulan', now()->month);
        $tahun = (int) $request->query('tahun', now()->year);
        $kelasAktif = $user->role === 'guru' ? $user->kelas : $request->query('kelas', '');

        $muridQuery = Murid::query()->orderBy('kelas')->orderBy('nama_lengkap');
        if ($kelasAktif) {
            $muridQuery->where('kelas', $kelasAktif);
        }

        $murids = $muridQuery->with(['penilaianHarians' => function ($q) use ($bulan, $tahun) {
            $q->whereMonth('tanggal_penilaian', $bulan)
              ->whereYear('tanggal_penilaian', $tahun);
        }])->get();

        $filename = "rekap_paud_{$tahun}_{$bulan}" . ($kelasAktif ? '_' . str_replace(' ', '_', strtolower($kelasAktif)) : '') . ".csv";

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($murids) {
            $file = fopen('php://output', 'w');
            // Tambahkan BOM agar Excel membaca karakter UTF-8 dengan rapi
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, ['No', 'NISN', 'Nama Murid', 'Kelas', 'BB', 'MB', 'BSH', 'BSB', 'Total Observasi', 'Capaian Dominan']);

            foreach ($murids as $idx => $murid) {
                $list = $murid->penilaianHarians;
                $bb  = $list->where('skala_penilaian', 'BB')->count();
                $mb  = $list->where('skala_penilaian', 'MB')->count();
                $bsh = $list->where('skala_penilaian', 'BSH')->count();
                $bsb = $list->where('skala_penilaian', 'BSB')->count();
                $total = $list->count();

                $dominan = '-';
                if ($total > 0) {
                    $counts = ['BSB' => $bsb, 'BSH' => $bsh, 'MB' => $mb, 'BB' => $bb];
                    arsort($counts);
                    $dominan = array_key_first($counts);
                }

                fputcsv($file, [
                    $idx + 1,
                    $murid->nisn ?? '-',
                    $murid->nama_lengkap,
                    $murid->kelas ?? 'Kelas A',
                    $bb,
                    $mb,
                    $bsh,
                    $bsb,
                    $total,
                    $dominan,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}