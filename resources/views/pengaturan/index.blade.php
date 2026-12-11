@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Pengaturan Sekolah</h1>
        <p class="text-muted small mb-0">Kelola identitas lembaga PAUD, gambar halaman masuk, dan akun pendidik</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
        <x-paud-icon name="check-circle" size="18" />
        <span>{{ session('success') }}</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pemberitahuan"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4" role="alert">
        <ul class="mb-0 small">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    <!-- Kolom Kiri: Navigasi Pengaturan -->
    <div class="col-lg-3">
        <div class="card-custom p-3">
            <div class="d-flex flex-column gap-1">
                <a href="#sectionProfil" class="btn btn-light text-start justify-content-start fw-semibold text-primary bg-primary-subtle border-0 py-2 px-3">
                    <x-paud-icon name="school" size="18" />
                    <span>Profil Sekolah</span>
                </a>
                <a href="#sectionGambarLogin" class="btn btn-light text-start justify-content-start fw-medium text-muted bg-transparent border-0 py-2 px-3">
                    <x-paud-icon name="image" size="18" />
                    <span>Gambar Halaman Login</span>
                </a>
                <a href="#sectionGuru" class="btn btn-light text-start justify-content-start fw-medium text-muted bg-transparent border-0 py-2 px-3">
                    <x-paud-icon name="kids" size="18" />
                    <span>Daftar Guru &amp; Akun</span>
                </a>
                <a href="{{ route('aspek.index') }}" class="btn btn-light text-start justify-content-start fw-medium text-muted bg-transparent border-0 py-2 px-3">
                    <x-paud-icon name="blocks" size="18" />
                    <span>Aspek &amp; Indikator</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Profil Sekolah, Gambar Login & Daftar Guru -->
    <div class="col-lg-9">
        <form action="{{ route('pengaturan.profil.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Kartu 1: Profil Sekolah -->
            <div class="card-custom p-4 mb-4" id="sectionProfil">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pb-3 mb-4 border-bottom">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center"
                             style="width: 52px; height: 52px;">
                            <x-paud-icon name="school" size="26" />
                        </div>
                        <div>
                            <h2 class="h5 fw-bold mb-0">{{ $profil->nama_sekolah }}</h2>
                            <small class="text-muted">NPSN: {{ $profil->npsn ?: '-' }} &bull; Tahun Ajaran {{ $profil->tahun_ajaran }}</small>
                        </div>
                    </div>
                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 d-inline-flex align-items-center gap-1">
                        <x-paud-icon name="check-circle" size="15" />
                        <span>Lembaga Aktif</span>
                    </span>
                </div>

                <div class="row g-3">
                    <div class="col-md-7">
                        <label for="namaSekolahInput" class="form-label small fw-semibold text-dark">Nama sekolah / PAUD</label>
                        <input id="namaSekolahInput" type="text" name="nama_sekolah" value="{{ old('nama_sekolah', $profil->nama_sekolah) }}" class="form-control bg-light" required>
                    </div>
                    <div class="col-md-5">
                        <label for="npsnInput" class="form-label small fw-semibold text-dark">NPSN</label>
                        <input id="npsnInput" type="text" name="npsn" value="{{ old('npsn', $profil->npsn) }}" class="form-control bg-light" placeholder="Contoh: 20261234">
                    </div>

                    <div class="col-md-6">
                        <label for="emailSekolahInput" class="form-label small fw-semibold text-dark">Email resmi</label>
                        <input id="emailSekolahInput" type="email" name="email" value="{{ old('email', $profil->email) }}" class="form-control bg-light" placeholder="info@paud.sch.id">
                    </div>
                    <div class="col-md-6">
                        <label for="teleponInput" class="form-label small fw-semibold text-dark">Telepon</label>
                        <input id="teleponInput" type="text" name="telepon" value="{{ old('telepon', $profil->telepon) }}" class="form-control bg-light" placeholder="(0251) 8321456">
                    </div>

                    <div class="col-md-7">
                        <label for="kepalaSekolahInput" class="form-label small fw-semibold text-dark">Kepala sekolah</label>
                        <input id="kepalaSekolahInput" type="text" name="kepala_sekolah" value="{{ old('kepala_sekolah', $profil->kepala_sekolah) }}" class="form-control bg-light" placeholder="Nama lengkap & gelar">
                    </div>
                    <div class="col-md-5">
                        <label for="tahunAjaranInput" class="form-label small fw-semibold text-dark">Tahun ajaran aktif</label>
                        <input id="tahunAjaranInput" type="text" name="tahun_ajaran" value="{{ old('tahun_ajaran', $profil->tahun_ajaran) }}" class="form-control bg-light" placeholder="2026/2027">
                    </div>

                    <div class="col-12">
                        <label for="alamatSekolahInput" class="form-label small fw-semibold text-dark">Alamat sekolah</label>
                        <textarea id="alamatSekolahInput" name="alamat" rows="2" class="form-control bg-light" placeholder="Alamat lengkap lembaga PAUD...">{{ old('alamat', $profil->alamat) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Kartu 2: Gambar Halaman Login -->
            <div class="card-custom p-4 mb-4" id="sectionGambarLogin">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <h2 class="h5 fw-bold mb-1">Gambar Halaman Login</h2>
                        <p class="text-muted small mb-0">Foto atau ilustrasi yang tampil di sisi kiri halaman masuk guru dan admin.</p>
                    </div>
                    @if($profil->hasCustomLoginImage())
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">Menggunakan Gambar Khusus</span>
                    @else
                        <span class="badge bg-light text-muted border rounded-pill px-3 py-2">Menggunakan Ilustrasi Bawaan</span>
                    @endif
                </div>

                @php $previewUrl = $profil->loginImageUrl(); @endphp

                <div class="row g-3 align-items-center">
                    <div class="col-md-5">
                        <div class="rounded-3 border bg-light overflow-hidden" style="aspect-ratio: 4 / 3;">
                            @if($previewUrl)
                                <img id="loginImagePreview" src="{{ $previewUrl }}" alt="Pratinjau gambar halaman login"
                                     width="400" height="300" class="w-100 h-100 object-fit-cover">
                            @else
                                <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-muted small p-3 text-center">
                                    <x-paud-icon name="image" size="28" />
                                    <span class="mt-2">Belum ada gambar</span>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-7">
                        <label for="gambarLoginInput" class="form-label small fw-semibold text-dark">Unggah gambar baru</label>
                        <input id="gambarLoginInput" type="file" name="gambar_login" class="form-control bg-light mb-2"
                               accept="image/jpeg,image/png,image/webp">
                        <div class="text-muted small mb-3">
                            Format JPG, PNG, atau WEBP maksimal 2 MB. Disarankan rasio mendatar (4:3) agar pas di panel kiri login.
                        </div>

                        @if($profil->hasCustomLoginImage())
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="hapus_gambar_login" value="1" id="hapusGambarLogin">
                                <label class="form-check-label small text-danger fw-medium" for="hapusGambarLogin">
                                    Hapus gambar khusus dan kembalikan ke ilustrasi bawaan PAUD
                                </label>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                    <button type="submit" class="btn btn-primary px-4">
                        <x-paud-icon name="check-circle" size="18" />
                        <span>Simpan Profil &amp; Gambar</span>
                    </button>
                </div>
            </div>
        </form>

        <!-- Kartu 3: Daftar Guru & Pengelola Akun -->
        <div class="card-custom p-4" id="sectionGuru">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h2 class="h5 fw-bold mb-1">Daftar Guru &amp; Pengelola</h2>
                    <p class="text-muted small mb-0">Akun guru kelas dan administrator yang memiliki akses ke sistem</p>
                </div>
                <a href="{{ route('users.create') }}" class="btn btn-outline-primary btn-sm px-3">
                    <x-paud-icon name="plus" size="16" />
                    <span>Tambah Akun Guru</span>
                </a>
            </div>

            <div class="d-flex flex-column gap-2">
                @foreach($users as $u)
                    @php
                        $words = explode(' ', trim($u->name));
                        $inisial = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                    @endphp
                    <div class="p-3 rounded-3 border bg-light d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-initials {{ $u->role === 'admin' ? 'bg-primary text-white' : 'bg-primary-subtle text-primary' }}">
                                {{ $inisial ?: '?' }}
                            </div>
                            <div>
                                <div class="fw-bold text-dark small">{{ $u->name }}</div>
                                <div class="text-muted" style="font-size: 0.77rem;">
                                    {{ $u->email }} &bull;
                                    <span class="fw-semibold text-primary">
                                        {{ $u->role === 'admin' ? 'Administrator' : 'Guru ' . ($u->kelas ?? '') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('users.edit', $u->id) }}" class="btn btn-sm btn-light border px-3">
                                <x-paud-icon name="pencil" size="15" />
                                <span>Edit</span>
                            </a>
                            @if($u->id !== auth()->id())
                                <form action="{{ route('users.destroy', $u->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus akun {{ $u->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border text-danger" title="Hapus Akun" aria-label="Hapus akun {{ $u->name }}">
                                        <x-paud-icon name="trash" size="15" />
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-3 p-3 rounded-3 small text-success d-flex align-items-center gap-2" style="background-color: #ECF7F0; border: 1px solid #B7E2C7;">
                <x-paud-icon name="shield" size="18" />
                <span>Setiap akun guru otomatis terkunci pada kelas masing-masing demi keamanan data peserta didik.</span>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('gambarLoginInput')?.addEventListener('change', function (e) {
        const file = e.target.files[0];
        const preview = document.getElementById('loginImagePreview');
        if (file && preview) {
            const reader = new FileReader();
            reader.onload = function (ev) {
                preview.src = ev.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
