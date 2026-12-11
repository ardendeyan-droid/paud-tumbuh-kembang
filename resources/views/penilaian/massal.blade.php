@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item"><a href="{{ route('penilaian.index') }}" class="text-decoration-none">Penilaian</a></li>
                <li class="breadcrumb-item active text-dark fw-semibold">Penilaian massal</li>
            </ol>
        </nav>
        <div class="d-flex align-items-center gap-2">
            <h1 class="h3 fw-bold mb-0">Penilaian Massal Kelas</h1>
            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-bold">{{ $kelasAktif }}</span>
        </div>
    </div>

    @if(auth()->user()->role === 'admin')
    <form action="{{ route('penilaian.massal') }}" method="GET" class="d-flex align-items-center gap-2">
        <label for="kelompokMassalSelect" class="small fw-semibold text-muted mb-0">Kelompok:</label>
        <select id="kelompokMassalSelect" name="kelas" class="form-select form-select-sm bg-white" onchange="this.form.submit()">
            <option value="Kelas A" {{ $kelasAktif == 'Kelas A' ? 'selected' : '' }}>Kelas A</option>
            <option value="Kelas B" {{ $kelasAktif == 'Kelas B' ? 'selected' : '' }}>Kelas B</option>
            <option value="Kelas C" {{ $kelasAktif == 'Kelas C' ? 'selected' : '' }}>Kelas C</option>
        </select>
    </form>
    @endif
</div>

@if(session('error'))
<div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
    <x-paud-icon name="alert" size="18" />
    <span>{{ session('error') }}</span>
</div>
@endif

@if($errors->any())
<div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4" role="alert">
    <ul class="mb-0 small">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('penilaian.massal.store') }}" method="POST">
    @csrf

    <div class="card-custom p-4 mb-4">
        <div class="row g-3">
            <div class="col-md-4">
                <label for="massalTanggal" class="form-label small fw-semibold text-muted">Tanggal observasi</label>
                <input id="massalTanggal" type="date" name="tanggal_penilaian" value="{{ old('tanggal_penilaian', date('Y-m-d')) }}" class="form-control bg-light" required>
            </div>
            <div class="col-md-8">
                <label for="massalIndikator" class="form-label small fw-semibold text-muted">Aspek &amp; Indikator yang Diamati</label>
                <select id="massalIndikator" name="indikator_id" class="form-select bg-light" required>
                    <option value="">Pilih Target atau Indikator Perkembangan</option>
                    @foreach($indikators as $indikator)
                    <option value="{{ $indikator->id }}" {{ old('indikator_id') == $indikator->id ? 'selected' : '' }}>
                        [{{ $indikator->aspek->nama_aspek ?? 'Umum' }}] {{ $indikator->deskripsi_indikator }}
                    </option>
                    @endforeach
                </select>
                <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Ketik pada kolom untuk mencari aspek atau indikator, lalu pilih dari daftar.</small>
            </div>
        </div>
    </div>

    <div class="card-custom overflow-hidden">
        <div class="p-4 pb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="h6 fw-bold mb-0">Daftar Murid {{ $kelasAktif }} ({{ $murids->count() }} anak)</h2>
                <small class="text-muted">Kosongkan pilihan skala apabila murid tidak hadir</small>
            </div>
            <span class="badge bg-light text-muted border">BB &bull; MB &bull; BSH &bull; BSB</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4" width="5%">No</th>
                        <th width="27%">Murid</th>
                        <th width="34%" class="text-center">Capaian Perkembangan</th>
                        <th class="pe-4" width="34%">Catatan Anekdot (Opsional)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($murids as $index => $murid)
                    @php
                    $words = explode(' ', trim($murid->nama_lengkap));
                    $inisial = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                    @endphp
                    <tr>
                        <td class="ps-4 text-muted small">{{ $index + 1 }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-initials bg-primary-subtle text-primary">
                                    {{ $inisial ?: '?' }}
                                </div>
                                <div>
                                    <div class="fw-bold text-dark small">{{ $murid->nama_lengkap }}</div>
                                    <div class="text-muted" style="font-size: 0.74rem;">NISN: {{ $murid->nisn ?? '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm" role="group" aria-label="Pilih skala capaian untuk {{ $murid->nama_lengkap }}">
                                @foreach(['BB' => 'skala-bb', 'MB' => 'skala-mb', 'BSH' => 'skala-bsh', 'BSB' => 'skala-bsb'] as $skala => $skalaClass)
                                <input type="radio"
                                    class="btn-check"
                                    name="nilai[{{ $murid->id }}][skala_penilaian]"
                                    id="skala_{{ $murid->id }}_{{ $skala }}"
                                    value="{{ $skala }}"
                                    {{ old("nilai.{$murid->id}.skala_penilaian") == $skala ? 'checked' : '' }}>
                                <label class="btn skala-btn {{ $skalaClass }} fw-bold px-3" for="skala_{{ $murid->id }}_{{ $skala }}">
                                    {{ $skala }}
                                </label>
                                @endforeach
                            </div>
                        </td>
                        <td class="pe-4">
                            <label for="catatan_{{ $murid->id }}" class="visually-hidden">Catatan untuk {{ $murid->nama_lengkap }}</label>
                            <input id="catatan_{{ $murid->id }}"
                                type="text"
                                name="nilai[{{ $murid->id }}][catatan_observasi]"
                                value="{{ old("nilai.{$murid->id}.catatan_observasi") }}"
                                class="form-control form-control-sm bg-light"
                                placeholder="Catatan singkat...">
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            Belum ada murid terdaftar di {{ $kelasAktif }}.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($murids->isNotEmpty())
        <div class="p-4 bg-light border-top d-flex justify-content-end gap-2">
            <a href="{{ route('dashboard') }}" class="btn btn-light border px-4">Batal</a>
            <button type="submit" class="btn btn-primary px-4">
                <x-paud-icon name="check-circle" size="17" />
                <span>Simpan Semua Penilaian</span>
            </button>
        </div>
        @endif
    </div>
</form>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<style>
    /* Samakan tinggi & tampilan dropdown pencarian dengan form lain di halaman */
    .ts-wrapper.form-select {
        min-height: 42px;
        cursor: pointer;
    }

    .ts-wrapper.form-select .ts-control {
        color: var(--text-main);
    }

    /* Indikator fokus mengikuti gaya focus bawaan form proyek */
    .ts-wrapper.form-select.focus {
        border-color: var(--primary-blue);
        box-shadow: 0 0 0 3px rgba(27, 118, 184, 0.14);
    }

    .ts-wrapper.form-select.focus .ts-control {
        box-shadow: none;
    }

    /* Ruang daftar hasil pencarian untuk banyak indikator */
    .ts-dropdown .ts-dropdown-content {
        max-height: 280px;
    }

    @media (max-width: 991.98px) {
        .ts-wrapper.form-select {
            min-height: 44px;
        }
    }

    /* Warna tombol skala capaian: BB merah, MB kuning, BSH hijau, BSB biru.
       Warna diseimbangkan dengan badge skala di halaman lain (danger/warning/success/primary) */
    .btn.skala-btn {
        --skala-color: #0E7490;
        --skala-rgb: 14, 116, 144;
        color: var(--skala-color);
        background-color: #FFFFFF;
        border: 1px solid var(--skala-color);
    }

    .btn.skala-bb {
        --skala-color: #C0392B;
        --skala-rgb: 192, 57, 43;
    }

    .btn.skala-mb {
        --skala-color: #B45309;
        --skala-rgb: 180, 83, 9;
    }

    .btn.skala-bsh {
        --skala-color: #15803D;
        --skala-rgb: 21, 128, 61;
    }

    .btn.skala-bsb {
        --skala-color: #0E7490;
        --skala-rgb: 14, 116, 144;
    }

    .btn.skala-btn:hover {
        color: var(--skala-color);
        background-color: rgba(var(--skala-rgb), 0.1);
        border-color: var(--skala-color);
    }

    .btn-check:focus+.btn.skala-btn,
    .btn-check:focus-visible+.btn.skala-btn {
        box-shadow: 0 0 0 3px rgba(var(--skala-rgb), 0.35);
    }

    .btn-check:checked+.btn.skala-btn {
        color: #FFFFFF;
        background-color: var(--skala-color);
        border-color: var(--skala-color);
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const indikatorSelect = document.getElementById('massalIndikator');
        if (!indikatorSelect || typeof TomSelect === 'undefined') {
            return;
        }

        new TomSelect(indikatorSelect, {
            placeholder: 'Pilih atau ketik untuk mencari indikator...',
            maxOptions: null,
            plugins: {
                dropdown_input: {}
            },
            render: {
                no_results: function() {
                    return '<div class="no-results">Tidak ada indikator yang cocok dengan pencarian</div>';
                }
            }
        });
    });
</script>
@endpush