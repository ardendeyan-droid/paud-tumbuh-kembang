@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h1 class="h3 fw-bold mb-0">Riwayat Penilaian</h1>
            @if(auth()->user()->role === 'guru')
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-bold">
                    {{ auth()->user()->kelas }}
                </span>
            @endif
        </div>
        <p class="text-muted small mb-0">Daftar seluruh catatan observasi perkembangan anak yang telah tersimpan</p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('penilaian.massal') }}" class="btn btn-outline-primary bg-white px-3">
            <x-paud-icon name="clipboard" size="17" />
            <span>Penilaian Massal</span>
        </a>
        <a href="{{ route('penilaian.create') }}" class="btn btn-primary px-3">
            <x-paud-icon name="plus" size="17" />
            <span>Penilaian Baru</span>
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
        <x-paud-icon name="check-circle" size="18" />
        <span>{{ session('success') }}</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pemberitahuan"></button>
    </div>
@endif

<!-- Bar Filter -->
<div class="card-custom p-3 mb-4">
    <form action="{{ route('penilaian.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-2">
            <label for="filterTanggal" class="form-label small fw-semibold text-muted mb-1">Tanggal</label>
            <input id="filterTanggal" type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-control form-control-sm bg-light">
        </div>

        @if(auth()->user()->role === 'admin')
        <div class="col-md-2">
            <label for="filterKelasPenilaian" class="form-label small fw-semibold text-muted mb-1">Kelas</label>
            <select id="filterKelasPenilaian" name="kelas" class="form-select form-select-sm bg-light">
                <option value="">Semua Kelas</option>
                <option value="Kelas A" {{ request('kelas') == 'Kelas A' ? 'selected' : '' }}>Kelas A</option>
                <option value="Kelas B" {{ request('kelas') == 'Kelas B' ? 'selected' : '' }}>Kelas B</option>
                <option value="Kelas C" {{ request('kelas') == 'Kelas C' ? 'selected' : '' }}>Kelas C</option>
            </select>
        </div>
        @endif

        <div class="{{ auth()->user()->role === 'admin' ? 'col-md-3' : 'col-md-4' }}">
            <label for="filterMuridPenilaian" class="form-label small fw-semibold text-muted mb-1">Nama murid</label>
            <select id="filterMuridPenilaian" name="murid_id" class="form-select form-select-sm bg-light">
                <option value="">Semua Murid</option>
                @foreach($murids as $murid)
                    <option value="{{ $murid->id }}" {{ request('murid_id') == $murid->id ? 'selected' : '' }}>
                        {{ $murid->nama_lengkap }} ({{ $murid->kelas }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label for="filterSkalaPenilaian" class="form-label small fw-semibold text-muted mb-1">Capaian</label>
            <select id="filterSkalaPenilaian" name="skala" class="form-select form-select-sm bg-light">
                <option value="">Semua Skala</option>
                <option value="BB" {{ request('skala') == 'BB' ? 'selected' : '' }}>BB</option>
                <option value="MB" {{ request('skala') == 'MB' ? 'selected' : '' }}>MB</option>
                <option value="BSH" {{ request('skala') == 'BSH' ? 'selected' : '' }}>BSH</option>
                <option value="BSB" {{ request('skala') == 'BSB' ? 'selected' : '' }}>BSB</option>
            </select>
        </div>

        <div class="{{ auth()->user()->role === 'admin' ? 'col-md-3' : 'col-md-4' }} d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-primary w-100">
                <x-paud-icon name="filter" size="15" />
                <span>Terapkan</span>
            </button>
            @if(request()->anyFilled(['tanggal', 'kelas', 'murid_id', 'skala']))
                <a href="{{ route('penilaian.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset Filter" aria-label="Reset filter penilaian">
                    <x-paud-icon name="reset" size="15" />
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Tabel Riwayat Penilaian -->
<div class="card-custom overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4" width="12%">Tanggal</th>
                    <th width="20%">Murid</th>
                    <th width="31%">Aspek &amp; Indikator</th>
                    <th width="10%" class="text-center">Capaian</th>
                    <th width="17%">Catatan</th>
                    <th class="text-end pe-4" width="10%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penilaians as $item)
                    @php
                        $badges = [
                            'BB'  => 'bg-danger-subtle text-danger',
                            'MB'  => 'bg-warning-subtle text-warning-emphasis',
                            'BSH' => 'bg-success-subtle text-success',
                            'BSB' => 'bg-primary-subtle text-primary',
                        ];
                    @endphp
                    <tr>
                        <td class="ps-4 small text-muted text-nowrap">
                            {{ \Carbon\Carbon::parse($item->tanggal_penilaian)->translatedFormat('d M Y') }}
                        </td>
                        <td>
                            <a href="{{ route('murid.show', $item->murid_id) }}" class="fw-bold text-decoration-none text-dark d-block">
                                {{ $item->murid->nama_lengkap ?? '-' }}
                            </a>
                            <span class="small text-muted">{{ $item->murid->kelas ?? '' }}</span>
                        </td>
                        <td class="small">
                            <span class="text-primary fw-semibold d-block">{{ $item->indikator->aspek->nama_aspek ?? '-' }}</span>
                            <span class="text-muted">{{ $item->indikator->deskripsi_indikator ?? '-' }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge {{ $badges[$item->skala_penilaian] ?? 'bg-secondary' }} rounded-pill px-3 py-1 fw-bold">
                                {{ $item->skala_penilaian }}
                            </span>
                        </td>
                        <td class="small text-muted">
                            {{ $item->catatan_observasi ?: '-' }}
                            @if(!empty($item->foto_bukti))
                                <button type="button"
                                        data-foto-url="{{ asset('storage/' . $item->foto_bukti) }}"
                                        data-foto-caption="{{ $item->murid->nama_lengkap ?? 'Murid' }} - {{ $item->indikator->aspek->nama_aspek ?? 'Observasi' }}"
                                        onclick="openFotoModal(this.dataset.fotoUrl, this.dataset.fotoCaption)"
                                        class="btn btn-sm bg-primary-subtle text-primary border-0 ms-1 px-2 py-0 d-inline-flex align-items-center gap-1"
                                        style="min-height: 26px; font-size: 0.76rem;">
                                    <x-paud-icon name="image" size="13" />
                                    <span>Foto</span>
                                </button>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('penilaian.edit', $item->id) }}" class="btn btn-sm btn-light border text-warning-emphasis" title="Edit Nilai" aria-label="Edit catatan penilaian">
                                    <x-paud-icon name="pencil" size="15" />
                                </a>
                                <form action="{{ route('penilaian.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus catatan penilaian ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border text-danger" title="Hapus Nilai" aria-label="Hapus catatan penilaian">
                                        <x-paud-icon name="trash" size="15" />
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <div class="mb-2 text-primary opacity-75">
                                <x-paud-icon name="clipboard" size="34" />
                            </div>
                            Belum ada data penilaian yang sesuai dengan filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-3 border-top">
        {{ $penilaians->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
