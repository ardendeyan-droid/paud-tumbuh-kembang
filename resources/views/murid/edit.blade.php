@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card-custom p-4">
            <div class="d-flex align-items-center gap-2 mb-4">
                <a href="{{ route('murid.show', $murid->id) }}" class="btn btn-sm btn-outline-secondary rounded-circle" aria-label="Kembali ke profil murid">
                    <x-paud-icon name="arrow-left" size="16" />
                </a>
                <h1 class="h4 fw-bold mb-0">Edit Data Murid</h1>
            </div>

            <form action="{{ route('murid.update', $murid->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="editNamaMurid" class="form-label fw-semibold">Nama Lengkap Murid</label>
                    <input id="editNamaMurid" type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $murid->nama_lengkap) }}" class="form-control" required>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="editNisnMurid" class="form-label fw-semibold">NISN</label>
                        <input id="editNisnMurid" type="text" name="nisn" value="{{ old('nisn', $murid->nisn) }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label for="editKelasMurid" class="form-label fw-semibold">Kelas</label>
                        <select id="editKelasMurid" name="kelas" class="form-select" required>
                            <option value="Kelas A" {{ old('kelas', $murid->kelas) === 'Kelas A' ? 'selected' : '' }}>Kelas A (Usia 3-4 Tahun)</option>
                            <option value="Kelas B" {{ old('kelas', $murid->kelas) === 'Kelas B' ? 'selected' : '' }}>Kelas B (Usia 4-5 Tahun)</option>
                            <option value="Kelas C" {{ old('kelas', $murid->kelas) === 'Kelas C' ? 'selected' : '' }}>Kelas C (Usia 5-6 Tahun)</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="editGenderMurid" class="form-label fw-semibold">Jenis Kelamin</label>
                        <select id="editGenderMurid" name="jenis_kelamin" class="form-select" required>
                            <option value="L" {{ old('jenis_kelamin', $murid->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $murid->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="editTglLahir" class="form-label fw-semibold">Tanggal Lahir</label>
                        <input id="editTglLahir" type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $murid->tanggal_lahir) }}" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="editOrtuMurid" class="form-label fw-semibold">Nama Orang Tua / Wali</label>
                    <input id="editOrtuMurid" type="text" name="nama_orang_tua" value="{{ old('nama_orang_tua', $murid->nama_orang_tua) }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="editAlamatMurid" class="form-label fw-semibold">Alamat Rumah</label>
                    <textarea id="editAlamatMurid" name="alamat" class="form-control" rows="3">{{ old('alamat', $murid->alamat) }}</textarea>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('murid.show', $murid->id) }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Update Data Murid</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
