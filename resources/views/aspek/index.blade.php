@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Rubrik Enam Aspek Perkembangan</h1>
        <p class="text-muted small mb-0">Kelola standar aspek dan indikator capaian kurikulum PAUD</p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-outline-primary bg-white px-3" data-bs-toggle="modal" data-bs-target="#modalTambahAspek">
            <x-paud-icon name="blocks" size="17" />
            <span>Tambah Aspek</span>
        </button>
        <button type="button" class="btn btn-primary px-3" data-bs-toggle="modal" data-bs-target="#modalTambahIndikator">
            <x-paud-icon name="plus" size="17" />
            <span>Tambah Indikator</span>
        </button>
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

<!-- Filter & Pencarian Rubrik -->
<div class="card-custom p-3 mb-4">
    <div class="row g-2 align-items-center">
        <div class="col-md-6">
            <label for="searchIndikator" class="visually-hidden">Cari deskripsi indikator perkembangan</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted">
                    <x-paud-icon name="search" size="17" />
                </span>
                <input type="text" id="searchIndikator" class="form-control border-start-0 bg-light" placeholder="Cari deskripsi indikator perkembangan...">
            </div>
        </div>
        <div class="col-md-6 d-flex flex-wrap justify-content-md-end align-items-center gap-2 small">
            <span class="text-muted fw-semibold me-1">Standar Skala:</span>
            <span class="badge bg-danger-subtle text-danger px-2 py-1">BB</span>
            <span class="badge bg-warning-subtle text-warning-emphasis px-2 py-1">MB</span>
            <span class="badge bg-success-subtle text-success px-2 py-1">BSH</span>
            <span class="badge bg-primary-subtle text-primary px-2 py-1">BSB</span>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- KOLOM KIRI: Daftar Aspek Perkembangan -->
    <div class="col-lg-4">
        <div class="card-custom p-3">
            <div class="px-2 py-1 mb-2 d-flex justify-content-between align-items-center">
                <span class="fw-bold text-dark small">Daftar aspek ({{ $aspeks->count() }})</span>
                <button type="button" class="btn btn-link btn-sm text-primary text-decoration-none p-0 fw-semibold" onclick="filterAspek('all', this)">
                    Tampilkan semua
                </button>
            </div>

            @php
                $aspekIcons = [
                    'aspek-agama',
                    'aspek-fisik',
                    'aspek-kognitif',
                    'aspek-bahasa',
                    'aspek-sosial',
                    'aspek-seni',
                ];
            @endphp

            <div class="d-flex flex-column gap-2" id="aspekListContainer">
                @forelse($aspeks as $idx => $aspek)
                    @php $icon = $aspekIcons[$idx % count($aspekIcons)]; @endphp
                    <div class="p-3 rounded-3 border aspek-tab-item d-flex align-items-center justify-content-between gap-2 {{ $idx === 0 ? 'border-primary bg-primary-subtle' : 'bg-white' }}"
                         style="transition: all 0.15s ease;">
                        <button type="button"
                                class="btn border-0 p-0 text-start d-flex align-items-center gap-3 flex-grow-1 bg-transparent justify-content-start"
                                onclick="filterAspek('aspek-{{ $aspek->id }}', this.closest('.aspek-tab-item'))">
                            <span class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 aspek-icon-box {{ $idx === 0 ? 'bg-primary text-white' : 'bg-light text-primary' }}"
                                  style="width: 38px; height: 38px;">
                                <x-paud-icon :name="$icon" size="20" />
                            </span>
                            <span>
                                <span class="fw-bold text-dark small d-block">{{ $aspek->nama_aspek }}</span>
                                <span class="text-muted d-block fw-normal" style="font-size: 0.74rem;">
                                    {{ $aspek->indikators->count() }} indikator terdaftar
                                </span>
                            </span>
                        </button>

                        <div class="d-flex align-items-center gap-1 flex-shrink-0">
                            <button type="button" class="btn btn-sm btn-light border py-0 px-2 text-warning-emphasis"
                                    data-bs-toggle="modal" data-bs-target="#modalEditAspek{{ $aspek->id }}" title="Edit Aspek" aria-label="Edit aspek {{ $aspek->nama_aspek }}">
                                <x-paud-icon name="pencil" size="14" />
                            </button>
                            <form action="{{ route('aspek.destroy', $aspek->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus aspek ini beserta seluruh indikatornya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border py-0 px-2 text-danger" title="Hapus Aspek" aria-label="Hapus aspek {{ $aspek->nama_aspek }}">
                                    <x-paud-icon name="trash" size="14" />
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted small">
                        Belum ada aspek perkembangan.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- KOLOM KANAN: Tabel Indikator & Matriks Capaian -->
    <div class="col-lg-8">
        @forelse($aspeks as $idx => $aspek)
            <div class="card-custom overflow-hidden mb-4 aspek-panel {{ $idx !== 0 ? 'd-none' : '' }}" id="aspek-{{ $aspek->id }}">
                <div class="p-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h2 class="h5 fw-bold mb-1">{{ $aspek->nama_aspek }}</h2>
                        <p class="text-muted small mb-0">Daftar indikator capaian dan acuan penilaian observasi harian</p>
                    </div>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-bold">
                        {{ $aspek->indikators->count() }} Indikator
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4" width="6%">No</th>
                                <th width="42%">Indikator Perkembangan</th>
                                <th width="10%" class="text-center">BB</th>
                                <th width="10%" class="text-center">MB</th>
                                <th width="10%" class="text-center">BSH</th>
                                <th width="10%" class="text-center">BSB</th>
                                <th class="text-end pe-4" width="12%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($aspek->indikators as $iIdx => $ind)
                                <tr class="indikator-row">
                                    <td class="ps-4 text-muted small">{{ $iIdx + 1 }}</td>
                                    <td class="fw-medium text-dark small indikator-text">
                                        {{ $ind->deskripsi_indikator }}
                                    </td>
                                    <td class="text-center"><span class="badge bg-danger-subtle text-danger">Perlu bimbingan</span></td>
                                    <td class="text-center"><span class="badge bg-warning-subtle text-warning-emphasis">Mulai tampak</span></td>
                                    <td class="text-center"><span class="badge bg-success-subtle text-success">Mandiri</span></td>
                                    <td class="text-center"><span class="badge bg-primary-subtle text-primary">Sangat mahir</span></td>
                                    <td class="text-end pe-4">
                                        <div class="d-inline-flex gap-1">
                                            <button type="button" class="btn btn-sm btn-light border text-warning-emphasis"
                                                    data-bs-toggle="modal" data-bs-target="#modalEditIndikator{{ $ind->id }}" title="Edit" aria-label="Edit indikator">
                                                <x-paud-icon name="pencil" size="14" />
                                            </button>
                                            <form action="{{ route('indikator.destroy', $ind->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus indikator ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-light border text-danger" title="Hapus" aria-label="Hapus indikator">
                                                    <x-paud-icon name="trash" size="14" />
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted small">
                                        Belum ada indikator pada aspek ini. Klik tombol <strong>Tambah Indikator</strong> di atas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @empty
            <div class="card-custom p-5 text-center text-muted">
                Silakan tambahkan aspek perkembangan terlebih dahulu.
            </div>
        @endforelse
    </div>
</div>

<!-- Semua Modal Ditempatkan di Luar Table & Container Flex/Overflow -->
@foreach($aspeks as $aspek)
    <!-- Modal Edit Aspek -->
    <div class="modal fade" id="modalEditAspek{{ $aspek->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('aspek.update', $aspek->id) }}" method="POST" class="modal-content rounded-4 border-0 shadow">
                @csrf
                @method('PUT')
                <div class="modal-header border-0 pb-0">
                    <h3 class="h6 modal-title fw-bold">Edit Aspek Perkembangan</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <label for="editAspekInput{{ $aspek->id }}" class="form-label small fw-semibold">Nama Aspek</label>
                    <input id="editAspekInput{{ $aspek->id }}" type="text" name="nama_aspek" value="{{ $aspek->nama_aspek }}" class="form-control" required>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    @foreach($aspek->indikators as $ind)
        <!-- Modal Edit Indikator -->
        <div class="modal fade" id="modalEditIndikator{{ $ind->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form action="{{ route('indikator.update', $ind->id) }}" method="POST" class="modal-content rounded-4 border-0 shadow">
                    @csrf
                    @method('PUT')
                    <div class="modal-header border-0 pb-0">
                        <h3 class="h6 modal-title fw-bold">Edit Indikator</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="editIndAspek{{ $ind->id }}" class="form-label small fw-semibold">Aspek Perkembangan</label>
                            <select id="editIndAspek{{ $ind->id }}" name="aspek_id" class="form-select" required>
                                @foreach($aspeks as $aOpt)
                                    <option value="{{ $aOpt->id }}" {{ $ind->aspek_id == $aOpt->id ? 'selected' : '' }}>
                                        {{ $aOpt->nama_aspek }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="editIndDesc{{ $ind->id }}" class="form-label small fw-semibold">Deskripsi Indikator</label>
                            <textarea id="editIndDesc{{ $ind->id }}" name="deskripsi_indikator" rows="3" class="form-control" required>{{ $ind->deskripsi_indikator }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endforeach

<!-- Modal Tambah Aspek -->
<div class="modal fade" id="modalTambahAspek" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('aspek.store') }}" method="POST" class="modal-content rounded-4 border-0 shadow">
            @csrf
            <div class="modal-header border-0 pb-0">
                <h3 class="h6 modal-title fw-bold">Tambah Aspek Perkembangan</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <label for="tambahAspekNama" class="form-label small fw-semibold">Nama Aspek</label>
                <input id="tambahAspekNama" type="text" name="nama_aspek" class="form-control" placeholder="Contoh: Nilai Agama dan Moral" required>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Aspek</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Indikator -->
<div class="modal fade" id="modalTambahIndikator" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('indikator.store') }}" method="POST" class="modal-content rounded-4 border-0 shadow">
            @csrf
            <div class="modal-header border-0 pb-0">
                <h3 class="h6 modal-title fw-bold">Tambah Indikator Baru</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="tambahIndAspek" class="form-label small fw-semibold">Pilih Aspek</label>
                    <select id="tambahIndAspek" name="aspek_id" class="form-select" required>
                        <option value="">Pilih Aspek Perkembangan</option>
                        @foreach($aspeks as $aOpt)
                            <option value="{{ $aOpt->id }}">{{ $aOpt->nama_aspek }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="tambahIndDesc" class="form-label small fw-semibold">Deskripsi Indikator</label>
                    <textarea id="tambahIndDesc" name="deskripsi_indikator" rows="3" class="form-control" placeholder="Contoh: Anak terbiasa berdoa sebelum dan sesudah melakukan kegiatan" required></textarea>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Indikator</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function filterAspek(targetId, el) {
        document.querySelectorAll('.aspek-tab-item').forEach(item => {
            item.classList.remove('border-primary', 'bg-primary-subtle');
            item.classList.add('bg-white');
            const iconBox = item.querySelector('.aspek-icon-box');
            if (iconBox) {
                iconBox.classList.remove('bg-primary', 'text-white');
                iconBox.classList.add('bg-light', 'text-primary');
            }
        });

        if (targetId === 'all') {
            document.querySelectorAll('.aspek-panel').forEach(p => p.classList.remove('d-none'));
            return;
        }

        if (el) {
            el.classList.remove('bg-white');
            el.classList.add('border-primary', 'bg-primary-subtle');
            const iconBox = el.querySelector('.aspek-icon-box');
            if (iconBox) {
                iconBox.classList.remove('bg-light', 'text-primary');
                iconBox.classList.add('bg-primary', 'text-white');
            }
        }

        document.querySelectorAll('.aspek-panel').forEach(panel => {
            if (panel.id === targetId) {
                panel.classList.remove('d-none');
            } else {
                panel.classList.add('d-none');
            }
        });
    }

    document.getElementById('searchIndikator')?.addEventListener('input', function () {
        const keyword = this.value.toLowerCase();
        if (keyword.length > 0) {
            document.querySelectorAll('.aspek-panel').forEach(p => p.classList.remove('d-none'));
        }
        document.querySelectorAll('.indikator-row').forEach(row => {
            const text = row.querySelector('.indikator-text').textContent.toLowerCase();
            row.style.display = text.includes(keyword) ? '' : 'none';
        });
    });
</script>
@endpush
