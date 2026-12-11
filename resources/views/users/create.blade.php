@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card-custom p-4">
            <div class="d-flex align-items-center gap-2 mb-4">
                <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary rounded-circle" aria-label="Kembali ke daftar pengguna">
                    <x-paud-icon name="arrow-left" size="16" />
                </a>
                <h1 class="h4 fw-bold mb-0">Tambah Akun Pengguna Baru</h1>
            </div>

            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="userNameInput" class="form-label fw-semibold">Nama Lengkap</label>
                    <input id="userNameInput" type="text" name="name" class="form-control" required placeholder="Contoh: Bu Winda, S.Pd">
                </div>

                <div class="mb-3">
                    <label for="userEmailInput" class="form-label fw-semibold">Alamat Email</label>
                    <input id="userEmailInput" type="email" name="email" class="form-control" required placeholder="winda@paud.com">
                </div>

                <div class="mb-3">
                    <label for="userPasswordInput" class="form-label fw-semibold">Password</label>
                    <input id="userPasswordInput" type="password" name="password" class="form-control" required placeholder="Minimal 6 karakter">
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="roleSelect" class="form-label fw-semibold">Role / Hak Akses</label>
                        <select name="role" id="roleSelect" class="form-select" required onchange="toggleKelasInput()">
                            <option value="guru" selected>Guru</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <div class="col-md-6" id="kelasContainer">
                        <label for="kelasSelect" class="form-label fw-semibold">Pengampu Kelas</label>
                        <select id="kelasSelect" name="kelas" class="form-select">
                            <option value="Kelas A">Kelas A (Usia 3-4 Tahun)</option>
                            <option value="Kelas B">Kelas B (Usia 4-5 Tahun)</option>
                            <option value="Kelas C">Kelas C (Usia 5-6 Tahun)</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('users.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Simpan Akun</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleKelasInput() {
    const role = document.getElementById('roleSelect').value;
    const kelasContainer = document.getElementById('kelasContainer');
    kelasContainer.style.display = (role === 'guru') ? 'block' : 'none';
}
</script>
@endsection
