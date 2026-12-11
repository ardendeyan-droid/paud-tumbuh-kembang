<?php

namespace App\Http\Controllers;

use App\Models\Murid;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MuridController extends Controller
{
    public function index(Request $request)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        $query = Murid::query();

        // 1. Kunci kelas otomatis jika yang login adalah Guru
        if ($user && $user->role === 'guru') {
            $query->where('kelas', $user->kelas);
        } elseif ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        // 2. Pencarian berdasarkan Nama Lengkap atau NISN
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%");
            });
        }

        // 3. Filter berdasarkan Jenis Kelamin (L / P)
        if ($request->filled('jenis_kelamin') && in_array($request->jenis_kelamin, ['L', 'P'])) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        $murids = $query->orderBy('kelas')
            ->orderBy('nama_lengkap')
            ->get();

        return view('murid.index', compact('murids'));
    }

    public function create()
    {
        return view('murid.create');
    }

    public function store(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'nama_lengkap'   => 'required|string|max:255',
            'nisn'           => 'nullable|regex:/^[0-9]+$/|max:20|unique:murids,nisn',
            'jenis_kelamin'  => 'required|in:L,P',
            'tanggal_lahir'  => 'required|date',
            'kelas'          => $user->role === 'admin' ? 'required|string|max:50' : 'nullable',
            'nama_orang_tua' => 'nullable|string|max:255',
            'alamat'         => 'nullable|string',
        ]);

        if ($user->role === 'guru') {
            $validated['kelas'] = $user->kelas;
        }

        Murid::create($validated);

        return redirect()->route('murid.index')->with('success', 'Data murid berhasil disimpan ke database!');
    }

    public function show($id)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        $murid = Murid::with(['penilaianHarians.indikator.aspek'])->findOrFail($id);

        if ($user && $user->role === 'guru' && $murid->kelas !== $user->kelas) {
            abort(403, 'Anda tidak memiliki akses ke murid kelas lain.');
        }

        return view('murid.show', compact('murid'));
    }

    public function edit($id)
    {
        $murid = Murid::findOrFail($id);
        return view('murid.edit', compact('murid'));
    }

    public function update(Request $request, $id)
    {
        $murid = Murid::findOrFail($id);

        $validated = $request->validate([
            'nama_lengkap'   => 'required|string|max:255',
            'nisn'           => 'nullable|regex:/^[0-9]+$/|max:20|unique:murids,nisn,' . $id,
            'jenis_kelamin'  => 'required|in:L,P',
            'tanggal_lahir'  => 'required|date',
            'kelas'          => 'required|string|max:50',
            'nama_orang_tua' => 'nullable|string|max:255',
            'alamat'         => 'nullable|string',
        ]);

        $murid->update($validated);

        return redirect()->route('murid.show', $murid->id)->with('success', 'Data murid berhasil diperbarui di database!');
    }

    public function destroy($id)
    {
        $murid = Murid::findOrFail($id);
        $murid->delete();

        return redirect()->route('murid.index')->with('success', 'Data murid berhasil dihapus dari database!');
    }

    private function prepareRaporData(Request $request, $id): array
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        $murid = Murid::findOrFail($id);

        if ($user && $user->role === 'guru' && $murid->kelas !== $user->kelas) {
            abort(403, 'Anda tidak memiliki akses untuk mencetak rapor murid dari kelas lain.');
        }

        $penilaianQuery = $murid->penilaianHarians()
            ->with('indikator.aspek')
            ->orderBy('tanggal_penilaian', 'asc');

        $bulanDipilih = $request->query('bulan');
        if ($bulanDipilih && preg_match('/^\d{4}-\d{2}$/', $bulanDipilih)) {
            [$tahun, $bulan] = explode('-', $bulanDipilih);
            $penilaianQuery->whereYear('tanggal_penilaian', $tahun)
                ->whereMonth('tanggal_penilaian', $bulan);
        } else {
            $bulanDipilih = null;
        }

        $penilaians = $penilaianQuery->get();

        $penilaianByAspek = $penilaians->groupBy(function ($item) {
            return $item->indikator?->aspek?->nama_aspek ?? 'Lain-lain / Indikator Belum Diatur';
        });

        $waliKelas = User::where('role', 'guru')
            ->where('kelas', $murid->kelas)
            ->first();

        return compact('murid', 'penilaianByAspek', 'bulanDipilih', 'waliKelas');
    }

    public function rapor(Request $request, $id)
    {
        return view('murid.rapor', $this->prepareRaporData($request, $id));
    }

    public function raporPdf(Request $request, $id)
    {
        $data = $this->prepareRaporData($request, $id);
        $slugNama = str_replace(' ', '_', strtolower($data['murid']->nama_lengkap));
        $filename = "rapor_{$slugNama}.pdf";

        $pdf = Pdf::loadView('murid.rapor_pdf', $data)->setPaper('a4', 'portrait');

        return $pdf->download($filename);
    }
}