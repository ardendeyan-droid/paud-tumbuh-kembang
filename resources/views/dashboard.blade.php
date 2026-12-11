@extends('layouts.app')

@section('content')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-4 d-flex align-items-center gap-2" role="alert">
    <x-paud-icon name="check-circle" size="18" />
    <span>{{ session('success') }}</span>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pemberitahuan"></button>
</div>
@endif

@php
$jam = now()->hour;
$sapaan = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam' ));
    $persenBulanIni=$totalMurid> 0 ? round(($sudahDinilaiBulanIni / $totalMurid) * 100) : 0;
    @endphp

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">
                {{ $sapaan }}{{ auth()->check() ? ', ' . auth()->user()->name : '' }}
            </h1>
            <p class="text-muted small mb-0">
                {{ $kelasAktif ? $kelasAktif : 'Semua Kelompok Belajar' }} &bull; Periode {{ \Carbon\Carbon::now()->translatedFormat('F Y') }}
            </p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            @if(!auth()->check() || auth()->user()->role === 'admin')
            <form action="{{ route('dashboard') }}" method="GET" class="d-flex gap-2 align-items-center">
                <label for="filterKelasDashboard" class="visually-hidden">Filter kelompok kelas</label>
                <select id="filterKelasDashboard" name="kelas" class="form-select form-select-sm bg-white" onchange="this.form.submit()">
                    <option value="">Semua Kelas</option>
                    <option value="Kelas A" {{ request('kelas') == 'Kelas A' ? 'selected' : '' }}>Kelas A</option>
                    <option value="Kelas B" {{ request('kelas') == 'Kelas B' ? 'selected' : '' }}>Kelas B</option>
                    <option value="Kelas C" {{ request('kelas') == 'Kelas C' ? 'selected' : '' }}>Kelas C</option>
                </select>
                @if(request('kelas'))
                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-secondary bg-white" title="Reset filter kelas" aria-label="Reset filter kelas">
                    <x-paud-icon name="reset" size="16" />
                </a>
                @endif
            </form>
            @endif

            @auth
            @if(in_array(auth()->user()->role, ['admin', 'guru']))
            <a href="{{ route('penilaian.create') }}" class="btn btn-primary px-3">
                <x-paud-icon name="plus" size="17" />
                <span>Penilaian Baru</span>
            </a>
            @endif
            @endauth
        </div>
    </div>

    <div class="row g-3 mb-4 align-items-stretch">
        <div class="col-lg-5">
            <div class="card-highlight-blue p-4 h-100 d-flex flex-column justify-content-between" style="border-top: 4px solid #0284C7;">
                <div>
                    <div class="stat-label" style="color: #0369A1;">Pemantauan Bulan Ini</div>
                    <div class="font-heading fw-bold" style="font-size: 1.9rem; line-height: 1.15; color: #0C4A6E;">
                        {{ $sudahDinilaiBulanIni }} <span class="fs-6 fw-semibold text-muted">/ {{ $totalMurid }} anak</span>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="progress-track">
                        <div class="progress-fill" role="progressbar" aria-valuenow="{{ $persenBulanIni }}" aria-valuemin="0" aria-valuemax="100"
                            style="width: {{ $persenBulanIni }}%; background-color: #0284C7;"></div>
                    </div>
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2 small">
                        <span class="text-muted">
                            @if($totalMurid === 0)
                            Belum ada data murid terdaftar.
                            @elseif($belumDinilai === 0)
                            Seluruh anak sudah diobservasi bulan ini.
                            @else
                            {{ $belumDinilai }} anak masih menunggu observasi.
                            @endif
                        </span>
                        <span class="fw-bold" style="color: #0369A1;">{{ $persenBulanIni }}%</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card-custom p-4 h-100" style="border-top: 4px solid #F59E0B;">
                <div class="font-heading fw-bold mb-3" style="font-size: 1rem;">Ringkasan Observasi</div>
                <div class="stat-row">
                    <div class="stat-item">
                        <div class="stat-label">Total Murid</div>
                        <div class="stat-value" style="color: #0E7490;">{{ $totalMurid }}</div>
                        <div class="stat-note">{{ $kelasAktif ? $kelasAktif : 'Seluruh kelas aktif' }}</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-label">Belum Dinilai</div>
                        <div class="stat-value" style="color: #B45309;">{{ $belumDinilai }}</div>
                        <div class="stat-note">Menunggu observasi bulan ini</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-label">Catatan Observasi</div>
                        <div class="stat-value" style="color: #15803D;">{{ $penilaianBulanIni }}</div>
                        <div class="stat-note">Dari {{ $totalPenilaian }} catatan tersimpan</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card-custom p-4 mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h2 class="h6 fw-bold mb-0">Progres Kelompok Belajar</h2>
                        <small class="text-muted">Anak yang sudah memiliki catatan observasi bulan ini</small>
                    </div>
                    <span class="text-muted small">{{ \Carbon\Carbon::now()->translatedFormat('M Y') }}</span>
                </div>

                @php
                $kelasColors = [
                'Kelas A' => ['bar' => '#0284C7', 'bg' => '#E0F2FE', 'text' => '#0369A1'],
                'Kelas B' => ['bar' => '#16A34A', 'bg' => '#DCFCE7', 'text' => '#15803D'],
                'Kelas C' => ['bar' => '#D97706', 'bg' => '#FEF3C7', 'text' => '#B45309'],
                ];
                @endphp
                @forelse($progresKelas as $pk)
                @php
                $kc = $kelasColors[$pk['nama']] ?? ['bar' => '#0E7490', 'bg' => '#E0F2FE', 'text' => '#0E7490'];
                @endphp
                <div class="progress-row py-3 border-bottom">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <span class="badge px-2 py-1 fw-bold" style="background-color: {{ $kc['bg'] }}; color: {{ $kc['text'] }}; font-size: 0.78rem;">{{ $pk['nama'] }}</span>
                        <span class="text-muted small">{{ $pk['terpantau'] }} dari {{ $pk['total'] }} murid</span>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="progress-track flex-grow-1" style="height: 8px; background-color: #EFECE4;">
                            <div class="progress-fill" role="progressbar" aria-valuenow="{{ $pk['persen'] }}" aria-valuemin="0" aria-valuemax="100"
                                style="width: {{ $pk['persen'] }}%; background-color: {{ $kc['bar'] }};"></div>
                        </div>
                        <span class="fw-bold small" style="min-width: 40px; text-align: right; color: {{ $kc['text'] }};">{{ $pk['persen'] }}%</span>
                    </div>
                </div>
                @empty
                <p class="text-muted small mb-0 py-3">Belum ada kelompok belajar terdaftar.</p>
                @endforelse
            </div>

            <div class="card-custom p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0">Catatan Observasi Terbaru</h2>
                    @auth
                    @if(in_array(auth()->user()->role, ['admin', 'guru']))
                    <a href="{{ route('penilaian.index') }}" class="text-primary text-decoration-none small fw-semibold">
                        Lihat semua
                    </a>
                    @endif
                    @endauth
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <tbody>
                            @php
                            $badges = [
                            'BB' => 'bg-danger-subtle text-danger',
                            'MB' => 'bg-warning-subtle text-warning-emphasis',
                            'BSH' => 'bg-success-subtle text-success',
                            'BSB' => 'bg-primary-subtle text-primary',
                            ];
                            @endphp
                            @forelse($penilaianTerbaru as $item)
                            <tr>
                                <td class="ps-0">
                                    <a href="{{ route('murid.show', $item->murid_id) }}" class="fw-bold text-dark text-decoration-none small d-block">
                                        {{ $item->murid->nama_lengkap ?? '-' }}
                                    </a>
                                    <span class="text-muted" style="font-size: 0.77rem;">
                                        {{ $item->indikator->aspek->nama_aspek ?? '-' }} &bull; {{ \Illuminate\Support\Str::limit($item->indikator->deskripsi_indikator ?? '-', 48) }}
                                    </span>
                                </td>
                                <td class="text-muted small text-nowrap text-end">
                                    {{ \Carbon\Carbon::parse($item->tanggal_penilaian)->translatedFormat('d M Y') }}
                                </td>
                                <td class="text-end pe-0" width="76">
                                    <span class="badge {{ $badges[$item->skala_penilaian] ?? 'bg-secondary' }} px-2 py-1">
                                        {{ $item->skala_penilaian }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted small">
                                    Belum ada catatan penilaian bulan ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-custom p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h2 class="h6 fw-bold mb-0">Akses Cepat</h2>
                    <span class="text-muted" style="font-size: 0.76rem;">
                        {{ \Carbon\Carbon::now()->translatedFormat('d M') }}
                    </span>
                </div>

                <div>
                    @auth
                    @if(in_array(auth()->user()->role, ['admin', 'guru']))
                    <a href="{{ route('penilaian.massal') }}" class="plain-link">
                        <span>
                            <span class="plain-link-title d-block">Observasi Harian Kelas</span>
                            <span class="plain-link-note">Input nilai satu kelas sekaligus</span>
                        </span>
                        <span class="text-muted"><x-paud-icon name="chevron-right" size="16" /></span>
                    </a>

                    <a href="{{ route('penilaian.create') }}" class="plain-link">
                        <span>
                            <span class="plain-link-title d-block">Catatan Anekdot Anak</span>
                            <span class="plain-link-note">Tambah observasi dan foto karya</span>
                        </span>
                        <span class="text-muted"><x-paud-icon name="chevron-right" size="16" /></span>
                    </a>

                    <a href="{{ route('rekap.index') }}" class="plain-link">
                        <span>
                            <span class="plain-link-title d-block">Rekap Penilaian Bulanan</span>
                            <span class="plain-link-note">Lihat ringkasan dan ekspor tabel</span>
                        </span>
                        <span class="text-muted"><x-paud-icon name="chevron-right" size="16" /></span>
                    </a>
                    @endif
                    @else
                    <a href="{{ route('murid.index') }}" class="plain-link">
                        <span>
                            <span class="plain-link-title d-block">Lihat Daftar Murid</span>
                            <span class="plain-link-note">Cek profil dan rapor peserta didik</span>
                        </span>
                        <span class="text-muted"><x-paud-icon name="chevron-right" size="16" /></span>
                    </a>
                    @endauth
                </div>
            </div>

            <div class="card-custom p-4">
                <h2 class="h6 fw-bold mb-2">Keterangan Skala Capaian</h2>
                <div>
                    <div class="scale-row">
                        <span class="text-muted">Belum Berkembang</span>
                        <span class="badge bg-danger-subtle text-danger px-2">BB</span>
                    </div>
                    <div class="scale-row">
                        <span class="text-muted">Mulai Berkembang</span>
                        <span class="badge bg-warning-subtle text-warning-emphasis px-2">MB</span>
                    </div>
                    <div class="scale-row">
                        <span class="text-muted">Berkembang Sesuai Harapan</span>
                        <span class="badge bg-success-subtle text-success px-2">BSH</span>
                    </div>
                    <div class="scale-row">
                        <span class="text-muted">Berkembang Sangat Baik</span>
                        <span class="badge bg-primary-subtle text-primary px-2">BSB</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection