@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card-custom p-4">
            <div class="d-flex align-items-center gap-2 mb-4">
                <a href="{{ route('murid.show', $penilaian->murid_id) }}" class="btn btn-sm btn-outline-secondary rounded-circle" aria-label="Kembali ke profil murid">
                    <x-paud-icon name="arrow-left" size="16" />
                </a>
                <h1 class="h4 fw-bold mb-0">Edit Penilaian Harian</h1>
            </div>

            @if($errors->any())
                <div class="alert alert-danger border-0 shadow-sm mb-4" role="alert">
                    <ul class="mb-0 small">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('penilaian.update', $penilaian->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row mb-3">
                    <div class="col-md-7">
                        <label for="editMuridSelect" class="form-label fw-semibold">Pilih Murid</label>
                        <select id="editMuridSelect" name="murid_id" class="form-select" required>
                            @foreach($murids as $murid)
                                <option value="{{ $murid->id }}" {{ old('murid_id', $penilaian->murid_id) == $murid->id ? 'selected' : '' }}>
                                    {{ $murid->nama_lengkap }} ({{ $murid->kelas }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-5">
                        <label for="editTanggalInput" class="form-label fw-semibold">Tanggal Penilaian</label>
                        <input id="editTanggalInput" type="date" name="tanggal_penilaian" value="{{ old('tanggal_penilaian', $penilaian->tanggal_penilaian) }}" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="editIndikatorSelect" class="form-label fw-semibold">Aspek &amp; Indikator Perkembangan</label>
                    <select id="editIndikatorSelect" name="indikator_id" class="form-select" required>
                        @foreach($indikators as $indikator)
                            <option value="{{ $indikator->id }}" {{ old('indikator_id', $penilaian->indikator_id) == $indikator->id ? 'selected' : '' }}>
                                [{{ $indikator->aspek->nama_aspek ?? 'Umum' }}] {{ $indikator->deskripsi_indikator }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="editSkalaSelect" class="form-label fw-semibold">Capaian Perkembangan</label>
                    <select id="editSkalaSelect" name="skala_penilaian" class="form-select" required>
                        <option value="BB" {{ old('skala_penilaian', $penilaian->skala_penilaian) == 'BB' ? 'selected' : '' }}>BB (Belum Berkembang)</option>
                        <option value="MB" {{ old('skala_penilaian', $penilaian->skala_penilaian) == 'MB' ? 'selected' : '' }}>MB (Mulai Berkembang)</option>
                        <option value="BSH" {{ old('skala_penilaian', $penilaian->skala_penilaian) == 'BSH' ? 'selected' : '' }}>BSH (Berkembang Sesuai Harapan)</option>
                        <option value="BSB" {{ old('skala_penilaian', $penilaian->skala_penilaian) == 'BSB' ? 'selected' : '' }}>BSB (Berkembang Sangat Baik)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="editCatatanInput" class="form-label fw-semibold">Catatan Observasi Guru</label>
                    <textarea id="editCatatanInput" name="catatan_observasi" class="form-control" rows="3">{{ old('catatan_observasi', $penilaian->catatan_observasi) }}</textarea>
                </div>

                <div class="mb-4 p-3 rounded-3 border bg-light">
                    <label for="editFotoBuktiInput" class="form-label fw-semibold">Foto Bukti Karya <span class="text-muted fw-normal">(Opsional)</span></label>
                    @if(!empty($penilaian->foto_bukti))
                        <div class="mb-2 d-flex align-items-center gap-3">
                            <button type="button"
                                    data-foto-url="{{ asset('storage/' . $penilaian->foto_bukti) }}"
                                    data-foto-caption="{{ $penilaian->murid->nama_lengkap ?? 'Murid' }} - Foto Bukti Karya"
                                    onclick="openFotoModal(this.dataset.fotoUrl, this.dataset.fotoCaption)"
                                    class="btn p-0 border-0 bg-transparent"
                                    aria-label="Perbesar foto bukti karya saat ini">
                                <img src="{{ asset('storage/' . $penilaian->foto_bukti) }}" alt="Foto bukti karya saat ini"
                                     width="96" height="72" class="rounded-3 border object-fit-cover">
                            </button>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="hapus_foto_bukti" value="1" id="hapusFotoBuktiCheck">
                                <label class="form-check-label small text-danger fw-medium" for="hapusFotoBuktiCheck">
                                    Hapus foto bukti ini
                                </label>
                            </div>
                        </div>
                    @endif
                    <input id="editFotoBuktiInput" type="file" name="foto_bukti" class="form-control bg-white" accept="image/jpeg,image/png,image/webp">
                    <small class="text-muted">Unggah foto baru untuk mengganti (JPG, PNG, WEBP maksimal 2MB).</small>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('murid.show', $penilaian->murid_id) }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Update Penilaian</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
