@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card-custom p-4">
            <div class="d-flex align-items-center gap-2 mb-4">
                <a href="{{ route('murid.index') }}" class="btn btn-sm btn-outline-secondary rounded-circle" aria-label="Kembali ke daftar murid">
                    <x-paud-icon name="arrow-left" size="16" />
                </a>
                <h1 class="h4 fw-bold mb-0">Tambah Data Murid Baru</h1>
            </div>

            <form action="{{ route('murid.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="namaMuridInput" class="form-label fw-semibold">Nama Lengkap Murid</label>
                    <input id="namaMuridInput" type="text" name="nama_lengkap" class="form-control" required placeholder="Contoh: Muhammad Rizky">
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="nisnInput" class="form-label fw-semibold">NISN <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input id="nisnInput" type="text" name="nisn" class="form-control" placeholder="10 Digit NISN">
                    </div>
                    <div class="col-md-6">
                        <label for="kelasInput" class="form-label fw-semibold">Kelas</label>
                        <select id="kelasInput" name="kelas" class="form-select" required>
                            <option value="Kelas A">Kelas A (Usia 3-4 Tahun)</option>
                            <option value="Kelas B">Kelas B (Usia 4-5 Tahun)</option>
                            <option value="Kelas C">Kelas C (Usia 5-6 Tahun)</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="genderInput" class="form-label fw-semibold">Jenis Kelamin</label>
                        <select id="genderInput" name="jenis_kelamin" class="form-select" required>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="tglLahirInput" class="form-label fw-semibold">Tanggal Lahir</label>
                        <input id="tglLahirInput" type="date" name="tanggal_lahir" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="ortuInput" class="form-label fw-semibold">Nama Orang Tua / Wali</label>
                    <input id="ortuInput" type="text" name="nama_orang_tua" class="form-control" placeholder="Nama Ayah/Ibu">
                </div>

                <div class="mb-3">
                    <label for="alamatInput" class="form-label fw-semibold">Alamat Rumah</label>
                    <textarea id="alamatInput" name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap"></textarea>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('murid.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Simpan Data Murid</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
