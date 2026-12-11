@extends('layouts.app')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
        <x-paud-icon name="check-circle" size="18" />
        <span>{{ session('success') }}</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pemberitahuan"></button>
    </div>
@endif

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item"><a href="{{ route('murid.index') }}" class="text-decoration-none">Daftar murid</a></li>
                <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">{{ $murid->nama_lengkap }}</li>
            </ol>
        </nav>
        <h1 class="h3 fw-bold mb-0">Profil Murid</h1>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('murid.rapor', $murid->id) }}" target="_blank" class="btn btn-outline-primary bg-white px-3">
            <x-paud-icon name="printer" size="17" />
            <span>Cetak Rapor</span>
        </a>
        @auth
            @if(in_array(auth()->user()->role, ['admin', 'guru']))
            <a href="{{ route('penilaian.create', ['murid_id' => $murid->id]) }}" class="btn btn-primary px-3">
                <x-paud-icon name="plus" size="17" />
                <span>Input Penilaian</span>
            </a>
            @endif
        @endauth
    </div>
</div>

@php
    $penilaians = $murid->penilaianHarians->sortByDesc('tanggal_penilaian');
    $words = explode(' ', trim($murid->nama_lengkap));
    $inisial = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));

    $countBSB = $penilaians->where('skala_penilaian', 'BSB')->count();
    $countBSH = $penilaians->where('skala_penilaian', 'BSH')->count();
    $countMB  = $penilaians->where('skala_penilaian', 'MB')->count();
    $countBB  = $penilaians->where('skala_penilaian', 'BB')->count();

    $byAspek = $penilaians->groupBy(function ($item) {
        return $item->indikator?->aspek?->nama_aspek ?? 'Aspek Umum';
    });

    $skorMap = ['BB' => 25, 'MB' => 50, 'BSH' => 75, 'BSB' => 100];
@endphp

<div class="row g-4">
    <!-- KOLOM KIRI: Kartu Biodata & Ringkasan Skala -->
    <div class="col-lg-4">
        <div class="card-custom p-4 mb-4 text-center">
            <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-4 bg-primary-subtle text-primary fw-bold"
                 style="width: 78px; height: 78px; font-size: 1.65rem;">
                {{ $inisial ?: '?' }}
            </div>

            <h2 class="h5 fw-bold mb-1">{{ $murid->nama_lengkap }}</h2>
            <div class="mb-3">
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-semibold">
                    {{ $murid->kelas ?? 'Kelas A' }}
                </span>
            </div>

            <div class="text-start border-top pt-3 small">
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">NISN</span>
                    <span class="fw-semibold text-dark">{{ $murid->nisn ?? '-' }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Jenis kelamin</span>
                    <span class="fw-semibold text-dark">{{ $murid->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Tanggal lahir</span>
                    <span class="fw-semibold text-dark">
                        @if($murid->tanggal_lahir)
                            {{ \Carbon\Carbon::parse($murid->tanggal_lahir)->translatedFormat('d M Y') }}
                            ({{ \Carbon\Carbon::parse($murid->tanggal_lahir)->age }} th)
                        @else
                            -
                        @endif
                    </span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Orang tua / Wali</span>
                    <span class="fw-semibold text-dark">{{ $murid->nama_orang_tua ?? '-' }}</span>
                </div>
                <div class="py-2">
                    <span class="text-muted d-block mb-1">Alamat</span>
                    <span class="fw-medium text-dark">{{ $murid->alamat ?? '-' }}</span>
                </div>
            </div>

            @auth
                @if(auth()->user()->role === 'admin')
                <div class="mt-3 pt-2 border-top">
                    <a href="{{ route('murid.edit', $murid->id) }}" class="btn btn-outline-secondary btn-sm w-100">
                        <x-paud-icon name="pencil" size="15" />
                        <span>Edit Data Murid</span>
                    </a>
                </div>
                @endif
            @endauth
        </div>

        <!-- Ringkasan Skala Capaian -->
        <div class="card-custom p-4">
            <h2 class="h6 fw-bold mb-3">Ringkasan Capaian</h2>
            <div class="row g-2 text-center">
                <div class="col-6">
                    <div class="p-3 rounded-3" style="background-color: #EAF4FC;">
                        <div class="fw-bold fs-4 text-primary">{{ $countBSB }}</div>
                        <div class="small fw-semibold text-primary">BSB</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 rounded-3" style="background-color: #ECF7F0;">
                        <div class="fw-bold fs-4 text-success">{{ $countBSH }}</div>
                        <div class="small fw-semibold text-success">BSH</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 rounded-3" style="background-color: #FEF6E6;">
                        <div class="fw-bold fs-4 text-warning-emphasis">{{ $countMB }}</div>
                        <div class="small fw-semibold text-warning-emphasis">MB</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 rounded-3" style="background-color: #FDF0F0;">
                        <div class="fw-bold fs-4 text-danger">{{ $countBB }}</div>
                        <div class="small fw-semibold text-danger">BB</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- KOLOM KANAN: Ringkasan per Aspek & Riwayat Observasi -->
    <div class="col-lg-8">
        <div class="card-custom p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="h5 fw-bold mb-1">Ringkasan Perkembangan</h2>
                    <p class="text-muted small mb-0">Rata-rata pencapaian indikator pada tiap aspek</p>
                </div>
                <span class="badge bg-light text-dark border">{{ $byAspek->count() }} Aspek dinilai</span>
            </div>

            @if($byAspek->isNotEmpty())
                <div class="row g-3">
                    @foreach($byAspek as $namaAspek => $items)
                        @php
                            $avgPersen = round($items->avg(fn($i) => $skorMap[$i->skala_penilaian] ?? 0));
                            $terakhir = $items->first()->skala_penilaian ?? '-';
                            $badgeMap = [
                                'BB'  => 'bg-danger-subtle text-danger',
                                'MB'  => 'bg-warning-subtle text-warning-emphasis',
                                'BSH' => 'bg-success-subtle text-success',
                                'BSB' => 'bg-primary-subtle text-primary',
                            ];
                        @endphp
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 border bg-light h-100">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <div class="fw-bold text-dark small">{{ $namaAspek }}</div>
                                    <span class="badge {{ $badgeMap[$terakhir] ?? 'bg-secondary' }} rounded-pill">
                                        {{ $terakhir }}
                                    </span>
                                </div>
                                <div class="progress bg-white border mb-2" style="height: 8px; border-radius: 10px;">
                                    <div class="progress-bar" style="width: {{ $avgPersen }}%; border-radius: 10px;"></div>
                                </div>
                                <div class="d-flex justify-content-between small text-muted">
                                    <span>{{ $items->count() }} observasi</span>
                                    <span class="fw-semibold text-dark">{{ $avgPersen }}%</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-4 text-muted small">
                    Belum ada data penilaian per aspek untuk murid ini.
                </div>
            @endif
        </div>

        <div class="card-custom p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="h5 fw-bold mb-1">Riwayat Perkembangan</h2>
                    <p class="text-muted small mb-0">Catatan observasi indikator dari waktu ke waktu</p>
                </div>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3">
                    {{ $penilaians->count() }} catatan
                </span>
            </div>

            @php
                $badges = [
                    'BB'  => 'bg-danger-subtle text-danger',
                    'MB'  => 'bg-warning-subtle text-warning-emphasis',
                    'BSH' => 'bg-success-subtle text-success',
                    'BSB' => 'bg-primary-subtle text-primary',
                ];
            @endphp

            <div class="d-flex flex-column gap-3">
                @forelse($penilaians as $item)
                    <div class="p-3 rounded-3 border bg-light">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                            <div>
                                <span class="badge bg-primary-subtle text-primary me-1">
                                    {{ $item->indikator->aspek->nama_aspek ?? 'Umum' }}
                                </span>
                                <span class="small text-muted">
                                    &bull; {{ \Carbon\Carbon::parse($item->tanggal_penilaian)->translatedFormat('d F Y') }}
                                </span>
                            </div>

                            <div class="d-flex align-items-center gap-2">
                                <span class="badge {{ $badges[$item->skala_penilaian] ?? 'bg-secondary' }} rounded-pill px-3 py-1 fw-bold">
                                    {{ $item->skala_penilaian }}
                                </span>

                                @auth
                                    @if(in_array(auth()->user()->role, ['admin', 'guru']))
                                    <a href="{{ route('penilaian.edit', $item->id) }}" class="btn btn-sm btn-light border text-warning-emphasis py-0 px-2" title="Edit" aria-label="Edit catatan penilaian">
                                        <x-paud-icon name="pencil" size="14" />
                                    </a>
                                    <form action="{{ route('penilaian.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus catatan penilaian ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border text-danger py-0 px-2" title="Hapus" aria-label="Hapus catatan penilaian">
                                            <x-paud-icon name="trash" size="14" />
                                        </button>
                                    </form>
                                    @endif
                                @endauth
                            </div>
                        </div>

                        <div class="fw-semibold text-dark small mb-1">
                            {{ $item->indikator->deskripsi_indikator ?? '-' }}
                        </div>

                        @if($item->catatan_observasi)
                            <div class="small text-muted bg-white p-2 rounded-3 border mt-2 d-flex align-items-start gap-2">
                                <span class="text-primary mt-1"><x-paud-icon name="crayon" size="15" /></span>
                                <span>{{ $item->catatan_observasi }}</span>
                            </div>
                        @endif

                        @if(!empty($item->foto_bukti))
                            <div class="mt-2">
                                <button type="button"
                                        data-foto-url="{{ asset('storage/' . $item->foto_bukti) }}"
                                        data-foto-caption="{{ $murid->nama_lengkap }} - {{ $item->indikator->aspek->nama_aspek ?? 'Observasi' }}"
                                        onclick="openFotoModal(this.dataset.fotoUrl, this.dataset.fotoCaption)"
                                        class="btn btn-light border d-inline-flex align-items-center gap-2 small fw-semibold text-primary px-2 py-1 rounded-3">
                                    <img src="{{ asset('storage/' . $item->foto_bukti) }}" alt="Foto bukti karya {{ $murid->nama_lengkap }}"
                                         width="44" height="44" class="rounded-2 object-fit-cover">
                                    <span>Lihat Foto Bukti Karya</span>
                                </button>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">
                        <div class="mb-2 text-primary opacity-75">
                            <x-paud-icon name="book" size="34" />
                        </div>
                        Belum ada catatan observasi untuk {{ $murid->nama_lengkap }}.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
