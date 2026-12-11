<?php

namespace App\Http\Controllers;

use App\Models\AspekPerkembangan;
use App\Models\Indikator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AspekIndikatorController extends Controller
{
    private function getForeignKey(): string
    {
        return Schema::hasColumn('indikators', 'aspek_perkembangan_id')
            ? 'aspek_perkembangan_id'
            : 'aspek_id';
    }

    public function index()
    {
        $aspeks = AspekPerkembangan::with('indikators')->get();
        return view('aspek.index', compact('aspeks'));
    }

    public function storeAspek(Request $request)
    {
        $request->validate([
            'nama_aspek' => 'required|string|max:255',
        ]);

        $data = ['nama_aspek' => $request->nama_aspek];

        if (Schema::hasColumn('aspek_perkembangans', 'kode_aspek')) {
            $prefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $request->nama_aspek), 0, 3));
            $data['kode_aspek'] = ($prefix ?: 'ASP') . '-' . rand(10, 99);
        }

        AspekPerkembangan::create($data);

        return redirect()->route('aspek.index')->with('success', 'Aspek perkembangan berhasil disimpan ke database!');
    }

    public function updateAspek(Request $request, $id)
    {
        $request->validate([
            'nama_aspek' => 'required|string|max:255',
        ]);

        $aspek = AspekPerkembangan::findOrFail($id);
        $aspek->update(['nama_aspek' => $request->nama_aspek]);

        return redirect()->route('aspek.index')->with('success', 'Aspek perkembangan berhasil diperbarui!');
    }

    public function destroyAspek($id)
    {
        $aspek = AspekPerkembangan::findOrFail($id);
        $aspek->delete();

        return redirect()->route('aspek.index')->with('success', 'Aspek perkembangan berhasil dihapus!');
    }

    public function storeIndikator(Request $request)
    {
        $request->validate([
            'aspek_id'            => 'required|exists:aspek_perkembangans,id',
            'deskripsi_indikator' => 'required|string',
        ]);

        $fk = $this->getForeignKey();

        $data = [
            $fk                   => $request->aspek_id,
            'deskripsi_indikator' => $request->deskripsi_indikator,
        ];

        if (Schema::hasColumn('indikators', 'kode_indikator')) {
            $data['kode_indikator'] = 'IND-' . rand(100, 999);
        }

        Indikator::create($data);

        return redirect()->route('aspek.index')->with('success', 'Indikator penilaian berhasil disimpan ke database!');
    }

    public function updateIndikator(Request $request, $id)
    {
        $request->validate([
            'aspek_id'            => 'required|exists:aspek_perkembangans,id',
            'deskripsi_indikator' => 'required|string',
        ]);

        $indikator = Indikator::findOrFail($id);
        $fk = $this->getForeignKey();

        $indikator->update([
            $fk                   => $request->aspek_id,
            'deskripsi_indikator' => $request->deskripsi_indikator,
        ]);

        return redirect()->route('aspek.index')->with('success', 'Indikator berhasil diperbarui!');
    }

    public function destroyIndikator($id)
    {
        $indikator = Indikator::findOrFail($id);
        $indikator->delete();

        return redirect()->route('aspek.index')->with('success', 'Indikator berhasil dihapus!');
    }
}