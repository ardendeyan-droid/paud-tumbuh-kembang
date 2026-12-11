<?php

namespace App\Http\Controllers;

use App\Models\Indikator;
use App\Models\Murid;
use App\Models\PenilaianHarian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class PenilaianHarianController extends Controller
{
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $query = PenilaianHarian::with(['murid', 'indikator.aspek']);

        if ($user->role === 'guru') {
            $query->whereHas('murid', function ($q) use ($user) {
                $q->where('kelas', $user->kelas);
            });
            $murids = Murid::where('kelas', $user->kelas)->orderBy('nama_lengkap')->get();
        } else {
            if ($request->filled('kelas')) {
                $query->whereHas('murid', function ($q) use ($request) {
                    $q->where('kelas', $request->kelas);
                });
            }
            $murids = Murid::orderBy('kelas')->orderBy('nama_lengkap')->get();
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_penilaian', $request->tanggal);
        }

        if ($request->filled('murid_id')) {
            $query->where('murid_id', $request->murid_id);
        }

        if ($request->filled('skala') && in_array($request->skala, ['BB', 'MB', 'BSH', 'BSB'])) {
            $query->where('skala_penilaian', $request->skala);
        }

        $penilaians = $query->orderByDesc('tanggal_penilaian')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('penilaian.index', compact('penilaians', 'murids'));
    }

    public function create(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->role === 'guru') {
            $murids = Murid::where('kelas', $user->kelas)
                ->orderBy('nama_lengkap')
                ->get();
        } else {
            $murids = Murid::orderBy('kelas')
                ->orderBy('nama_lengkap')
                ->get();
        }

        $indikators = Indikator::with('aspek')->get();
        $selectedMuridId = $request->query('murid_id');

        return view('penilaian.create', compact('murids', 'indikators', 'selectedMuridId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'murid_id'          => 'required|exists:murids,id',
            'indikator_id'      => 'required|exists:indikators,id',
            'tanggal_penilaian' => 'required|date',
            'skala_penilaian'   => 'required|in:BB,MB,BSH,BSB',
            'catatan_observasi' => 'nullable|string',
            'foto_bukti'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $murid = Murid::findOrFail($request->murid_id);

        if ($user->role === 'guru' && $murid->kelas !== $user->kelas) {
            abort(403, 'Anda hanya dapat menginput penilaian untuk murid di kelas Anda (' . $user->kelas . ').');
        }

        $data = [
            'murid_id'          => $request->murid_id,
            'indikator_id'      => $request->indikator_id,
            'tanggal_penilaian' => $request->tanggal_penilaian,
            'skala_penilaian'   => $request->skala_penilaian,
            'catatan_observasi' => $request->catatan_observasi,
        ];

        if (Schema::hasColumn('penilaian_harians', 'user_id')) {
            $data['user_id'] = $user->id;
        }

        if ($request->hasFile('foto_bukti') && Schema::hasColumn('penilaian_harians', 'foto_bukti')) {
            $data['foto_bukti'] = $request->file('foto_bukti')->store('bukti_karya', 'public');
        }

        PenilaianHarian::create($data);

        return redirect()->route('murid.show', $murid->id)
            ->with('success', 'Penilaian harian berhasil disimpan!');
    }

    public function edit($id)
    {
        $penilaian = PenilaianHarian::with('murid')->findOrFail($id);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->role === 'guru' && $penilaian->murid->kelas !== $user->kelas) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah penilaian murid kelas lain.');
        }

        if ($user->role === 'guru') {
            $murids = Murid::where('kelas', $user->kelas)
                ->orderBy('nama_lengkap')
                ->get();
        } else {
            $murids = Murid::orderBy('kelas')
                ->orderBy('nama_lengkap')
                ->get();
        }

        $indikators = Indikator::with('aspek')->get();

        return view('penilaian.edit', compact('penilaian', 'murids', 'indikators'));
    }

    public function update(Request $request, $id)
    {
        $penilaian = PenilaianHarian::with('murid')->findOrFail($id);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->role === 'guru' && $penilaian->murid->kelas !== $user->kelas) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah penilaian murid kelas lain.');
        }

        $request->validate([
            'murid_id'          => 'required|exists:murids,id',
            'indikator_id'      => 'required|exists:indikators,id',
            'tanggal_penilaian' => 'required|date',
            'skala_penilaian'   => 'required|in:BB,MB,BSH,BSB',
            'catatan_observasi' => 'nullable|string',
            'foto_bukti'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hapus_foto_bukti'  => 'nullable|boolean',
        ]);

        $targetMurid = Murid::findOrFail($request->murid_id);

        if ($user->role === 'guru' && $targetMurid->kelas !== $user->kelas) {
            abort(403, 'Anda tidak dapat memindahkan penilaian ke murid kelas lain.');
        }

        $updateData = [
            'murid_id'          => $request->murid_id,
            'indikator_id'      => $request->indikator_id,
            'tanggal_penilaian' => $request->tanggal_penilaian,
            'skala_penilaian'   => $request->skala_penilaian,
            'catatan_observasi' => $request->catatan_observasi,
        ];

        if (Schema::hasColumn('penilaian_harians', 'foto_bukti')) {
            if ($request->boolean('hapus_foto_bukti') && $penilaian->foto_bukti) {
                Storage::disk('public')->delete($penilaian->foto_bukti);
                $updateData['foto_bukti'] = null;
            }

            if ($request->hasFile('foto_bukti')) {
                if ($penilaian->foto_bukti) {
                    Storage::disk('public')->delete($penilaian->foto_bukti);
                }
                $updateData['foto_bukti'] = $request->file('foto_bukti')->store('bukti_karya', 'public');
            }
        }

        $penilaian->update($updateData);

        return redirect()->route('murid.show', $targetMurid->id)
            ->with('success', 'Data penilaian berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $penilaian = PenilaianHarian::with('murid')->findOrFail($id);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->role === 'guru' && $penilaian->murid->kelas !== $user->kelas) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus penilaian murid kelas lain.');
        }

        if (!empty($penilaian->foto_bukti)) {
            Storage::disk('public')->delete($penilaian->foto_bukti);
        }

        $muridId = $penilaian->murid_id;
        $penilaian->delete();

        return redirect()->route('murid.show', $muridId)
            ->with('success', 'Data penilaian berhasil dihapus!');
    }

    public function createMassal(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->role === 'guru') {
            $kelasAktif = $user->kelas;
        } else {
            $kelasAktif = $request->query('kelas', 'Kelas A');
        }

        $murids = Murid::where('kelas', $kelasAktif)
            ->orderBy('nama_lengkap')
            ->get();

        $indikators = Indikator::with('aspek')->get();

        return view('penilaian.massal', compact('murids', 'indikators', 'kelasAktif'));
    }

    public function storeMassal(Request $request)
    {
        $request->validate([
            'tanggal_penilaian'         => 'required|date',
            'indikator_id'              => 'required|exists:indikators,id',
            'nilai'                     => 'required|array',
            'nilai.*.skala_penilaian'   => 'nullable|in:BB,MB,BSH,BSB',
            'nilai.*.catatan_observasi' => 'nullable|string',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $hasUserId = Schema::hasColumn('penilaian_harians', 'user_id');
        $savedCount = DB::transaction(function () use ($request, $user, $hasUserId) {
            $count = 0;

            foreach ($request->nilai as $muridId => $item) {
                if (empty($item['skala_penilaian'])) {
                    continue;
                }

                $murid = Murid::find($muridId);
                if (! $murid) {
                    continue;
                }

                if ($user->role === 'guru' && $murid->kelas !== $user->kelas) {
                    abort(403, 'Anda tidak memiliki akses untuk menilai murid kelas lain.');
                }

                $data = [
                    'murid_id'          => $murid->id,
                    'indikator_id'      => $request->indikator_id,
                    'tanggal_penilaian' => $request->tanggal_penilaian,
                    'skala_penilaian'   => $item['skala_penilaian'],
                    'catatan_observasi' => $item['catatan_observasi'] ?? null,
                ];

                if ($hasUserId) {
                    $data['user_id'] = $user->id;
                }

                PenilaianHarian::create($data);
                $count++;
            }

            return $count;
        });

        if ($savedCount === 0) {
            return back()->withInput()->with('error', 'Pilih minimal satu capaian perkembangan murid sebelum menyimpan.');
        }

        return redirect()->route('dashboard')
            ->with('success', "Berhasil menyimpan {$savedCount} data penilaian harian sekaligus!");
    }
}