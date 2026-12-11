@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item"><a href="{{ route('penilaian.index') }}" class="text-decoration-none">Penilaian</a></li>
                <li class="breadcrumb-item active text-dark fw-semibold">Input penilaian harian</li>
            </ol>
        </nav>
        <h1 class="h3 fw-bold mb-0">Penilaian Harian</h1>
    </div>

    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('penilaian.massal') }}" class="btn btn-outline-primary bg-white px-3">
            <x-paud-icon name="clipboard" size="17" />
            <span>Mode Massal Satu Kelas</span>
        </a>
        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2 d-inline-flex align-items-center gap-1">
            <x-paud-icon name="check-circle" size="15" />
            <span>Kurikulum PAUD</span>
        </span>
    </div>
</div>

<!-- Stepper 4 Langkah -->
<div class="card-custom p-3 mb-4">
    <div class="row g-2 text-center small fw-semibold">
        <div class="col-6 col-md-3">
            <div class="py-2 px-3 rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center gap-2" id="step1Box">
                <span class="badge bg-primary rounded-circle">1</span>
                <span>Pilih murid</span>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="py-2 px-3 rounded-3 bg-light text-muted d-flex align-items-center justify-content-center gap-2" id="step2Box">
                <span class="badge bg-secondary rounded-circle" id="step2Badge">2</span>
                <span>Isi penilaian</span>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="py-2 px-3 rounded-3 bg-light text-muted d-flex align-items-center justify-content-center gap-2" id="step3Box">
                <span class="badge bg-secondary rounded-circle" id="step3Badge">3</span>
                <span>Catatan &amp; bukti</span>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="py-2 px-3 rounded-3 bg-light text-muted d-flex align-items-center justify-content-center gap-2">
                <span class="badge bg-secondary rounded-circle">4</span>
                <span>Simpan</span>
            </div>
        </div>
    </div>
</div>

@if($errors->any())
<div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4" role="alert">
    <ul class="mb-0 small">
        @foreach($errors->all() as $err)
        <li>{{ $err }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('penilaian.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card-custom p-4 mb-4">
                <div class="row g-3 mb-3">
                    <div class="col-md-5">
                        <label for="tanggalObservasi" class="form-label small fw-semibold text-muted">Tanggal observasi</label>
                        <input id="tanggalObservasi" type="date" name="tanggal_penilaian" value="{{ old('tanggal_penilaian', date('Y-m-d')) }}" class="form-control bg-light" required>
                    </div>
                    <div class="col-md-7">
                        <label for="muridSelect" class="form-label small fw-semibold text-muted">Pilih peserta didik</label>
                        <select name="murid_id" id="muridSelect" class="form-select bg-light fw-semibold" required>
                            <option value="">Pilih nama murid</option>
                            @foreach($murids as $m)
                            <option value="{{ $m->id }}"
                                data-kelas="{{ $m->kelas ?? 'Kelas A' }}"
                                data-nisn="{{ $m->nisn ?? '-' }}"
                                {{ old('murid_id', $selectedMuridId) == $m->id ? 'selected' : '' }}>
                                {{ $m->nama_lengkap }} ({{ $m->kelas ?? 'Kelas A' }})
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Preview Murid Terpilih -->
                <div class="p-3 rounded-3 d-flex align-items-center justify-content-between"
                    style="background-color: #EAF4FC; border: 1px solid #BFE0F7;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-initials bg-primary text-white fw-bold" id="muridAvatar">
                            <x-paud-icon name="person" size="18" />
                        </div>
                        <div>
                            <div class="fw-bold text-dark small" id="muridPreviewName">Belum ada murid dipilih</div>
                            <div class="text-primary" style="font-size: 0.77rem;" id="muridPreviewMeta">
                                Silakan pilih nama anak pada kolom di atas
                            </div>
                        </div>
                    </div>
                    <span class="badge bg-white text-primary border px-3 py-1 rounded-pill" id="muridPreviewKelas">-</span>
                </div>
            </div>

            <div class="card-custom p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h2 class="h6 fw-bold mb-0">Penilaian Indikator</h2>
                        <small class="text-muted">Pilih indikator perkembangan dan tentukan capaian anak</small>
                    </div>
                    <span class="badge bg-light text-muted border">4 Tingkat Capaian</span>
                </div>

                <div class="mb-4">
                    <label for="indikatorSelect" class="form-label small fw-semibold text-dark">Aspek &amp; Indikator yang Diamati</label>
                    <select name="indikator_id" id="indikatorSelect" class="form-select" required>
                        <option value="">Pilih Aspek dan Target Indikator</option>
                        @foreach($indikators as $ind)
                        <option value="{{ $ind->id }}" {{ old('indikator_id') == $ind->id ? 'selected' : '' }}>
                            [{{ $ind->aspek->nama_aspek ?? 'Umum' }}] {{ $ind->deskripsi_indikator }}
                        </option>
                        @endforeach
                    </select>
                    <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Ketik pada kolom untuk mencari aspek atau indikator, lalu pilih dari daftar.</small>
                </div>

                <div class="form-label small fw-semibold text-dark mb-2">Tingkat Capaian Perkembangan</div>
                @php
                $skalaOptions = [
                'BB' => ['title' => 'Belum Berkembang', 'desc' => 'Anak masih memerlukan bimbingan penuh dari guru'],
                'MB' => ['title' => 'Mulai Berkembang', 'desc' => 'Anak masih perlu diingatkan atau dibantu guru'],
                'BSH' => ['title' => 'Berkembang Sesuai Harapan', 'desc' => 'Anak sudah dapat melakukan secara mandiri dan konsisten'],
                'BSB' => ['title' => 'Berkembang Sangat Baik', 'desc' => 'Anak mandiri dan mampu membantu temannya'],
                ];
                @endphp

                <div class="d-flex flex-column gap-2">
                    @foreach($skalaOptions as $kode => $opt)
                    <label for="skalaOption{{ $kode }}" class="p-3 rounded-3 border bg-light d-flex align-items-center justify-content-between gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <input id="skalaOption{{ $kode }}" class="form-check-input mt-0 skala-radio" type="radio" name="skala_penilaian"
                                value="{{ $kode }}" {{ old('skala_penilaian') == $kode ? 'checked' : '' }} required>
                            <div>
                                <div class="fw-bold text-dark small">{{ $opt['title'] }}</div>
                                <div class="text-muted" style="font-size: 0.77rem;">{{ $opt['desc'] }}</div>
                            </div>
                        </div>
                        <span class="badge bg-white text-dark border px-3 py-2 fw-bold">{{ $kode }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-custom p-4 mb-4">
                <label for="catatanInput" class="h6 fw-bold mb-1 d-block">Catatan Anekdot</label>
                <p class="text-muted small mb-3">Ceritakan perilaku atau ucapan spesifik anak saat kegiatan</p>

                <textarea name="catatan_observasi" id="catatanInput" rows="4" class="form-control bg-light"
                    placeholder="Contoh: Ananda mampu mengantre dengan tertib saat mencuci tangan sebelum makan...">{{ old('catatan_observasi') }}</textarea>
            </div>

            <div class="card-custom p-4 mb-4">
                <div class="h6 fw-bold mb-1">Bukti Karya</div>
                <p class="text-muted small mb-3">Unggah foto kegiatan atau hasil karya anak (opsional)</p>

                <label for="fotoBuktiInput" class="w-100 p-4 rounded-3 text-center d-block"
                    style="border: 2px dashed #C8C3B8; background-color: #F9F8F5;">
                    <div id="uploadPlaceholder">
                        <div class="mx-auto mb-2 rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center"
                            style="width: 44px; height: 44px;">
                            <x-paud-icon name="camera" size="22" />
                        </div>
                        <div class="fw-semibold text-dark small">Pilih foto bukti karya</div>
                        <div class="text-muted" style="font-size: 0.75rem;">JPG, PNG, atau WEBP (Maks. 2MB)</div>
                    </div>
                    <img id="fotoPreview" src="#" alt="Pratinjau foto bukti karya" class="img-fluid rounded-3 d-none mx-auto" style="max-height: 170px;">
                </label>
                <input type="file" name="foto_bukti" id="fotoBuktiInput" class="d-none" accept="image/*">
            </div>

            <button type="submit" class="btn btn-primary w-100 py-3 mb-2">
                <x-paud-icon name="check-circle" size="18" />
                <span>Simpan Penilaian</span>
            </button>
            <a href="{{ route('penilaian.index') }}" class="btn btn-light border w-100 py-2 text-muted">
                Batal &amp; Kembali
            </a>
        </div>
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
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const indikatorSelect = document.getElementById('indikatorSelect');
        if (indikatorSelect && typeof TomSelect !== 'undefined') {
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
        }

        const muridSelect = document.getElementById('muridSelect');
        const previewName = document.getElementById('muridPreviewName');
        const previewMeta = document.getElementById('muridPreviewMeta');
        const previewKelas = document.getElementById('muridPreviewKelas');
        const previewAvatar = document.getElementById('muridAvatar');
        const defaultAvatarHtml = previewAvatar.innerHTML;

        function updateMuridPreview() {
            const opt = muridSelect.options[muridSelect.selectedIndex];
            if (opt && opt.value) {
                const fullText = opt.text.split('(')[0].trim();
                const kelas = opt.getAttribute('data-kelas') || '-';
                const nisn = opt.getAttribute('data-nisn') || '-';
                const words = fullText.split(' ');
                const init = (words[0][0] + (words[1] ? words[1][0] : '')).toUpperCase();

                previewName.textContent = fullText;
                previewMeta.textContent = 'NISN: ' + nisn;
                previewKelas.textContent = kelas;
                previewAvatar.textContent = init;
            } else {
                previewName.textContent = 'Belum ada murid dipilih';
                previewMeta.textContent = 'Silakan pilih nama anak pada kolom di atas';
                previewKelas.textContent = '-';
                previewAvatar.innerHTML = defaultAvatarHtml;
            }
        }

        muridSelect.addEventListener('change', updateMuridPreview);
        updateMuridPreview();

        document.querySelectorAll('.skala-radio').forEach(radio => {
            radio.addEventListener('change', () => {
                document.getElementById('step2Box').className = 'py-2 px-3 rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center gap-2';
                document.getElementById('step2Badge').className = 'badge bg-primary rounded-circle';
            });
        });

        const fotoInput = document.getElementById('fotoBuktiInput');
        const fotoPreview = document.getElementById('fotoPreview');
        const uploadPlaceholder = document.getElementById('uploadPlaceholder');

        fotoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(ev) {
                    fotoPreview.src = ev.target.result;
                    fotoPreview.classList.remove('d-none');
                    uploadPlaceholder.classList.add('d-none');
                };
                reader.readAsDataURL(file);

                document.getElementById('step3Box').className = 'py-2 px-3 rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center gap-2';
                document.getElementById('step3Badge').className = 'badge bg-primary rounded-circle';
            }
        });
    });
</script>
@endpush