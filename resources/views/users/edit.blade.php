@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card-custom p-4">
            <div class="d-flex align-items-center gap-2 mb-4">
                <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary rounded-circle" aria-label="Kembali ke daftar pengguna">
                    <x-paud-icon name="arrow-left" size="16" />
                </a>
                <h1 class="h4 fw-bold mb-0">Edit Akun Pengguna</h1>
            </div>

            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="editUserName" class="form-label fw-semibold">Nama Lengkap</label>
                    <input id="editUserName" type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="editUserEmail" class="form-label fw-semibold">Alamat Email</label>
                    <input id="editUserEmail" type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="editUserPassword" class="form-label fw-semibold">Password Baru <span class="text-muted fw-normal">(Kosongkan jika tidak ingin diubah)</span></label>
                    <input id="editUserPassword" type="password" name="password" class="form-control" placeholder="Masukkan kata sandi baru">
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="roleSelect" class="form-label fw-semibold">Role / Hak Akses</label>
                        <select name="role" id="roleSelect" class="form-select" required onchange="toggleKelasInput()">
                            <option value="guru" {{ $user->role === 'guru' ? 'selected' : '' }}>Guru</option>
                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>

                    <div class="col-md-6" id="kelasContainer" style="{{ $user->role === 'admin' ? 'display:none;' : '' }}">
                        <label for="editKelasSelect" class="form-label fw-semibold">Pengampu Kelas</label>
                        <select id="editKelasSelect" name="kelas" class="form-select">
                            <option value="Kelas A" {{ $user->kelas === 'Kelas A' ? 'selected' : '' }}>Kelas A (Usia 3-4 Tahun)</option>
                            <option value="Kelas B" {{ $user->kelas === 'Kelas B' ? 'selected' : '' }}>Kelas B (Usia 4-5 Tahun)</option>
                            <option value="Kelas C" {{ $user->kelas === 'Kelas C' ? 'selected' : '' }}>Kelas C (Usia 5-6 Tahun)</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('users.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Update Akun</button>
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
