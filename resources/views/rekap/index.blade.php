@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Rekap Penilaian Kelas</h1>
        <p class="text-muted small mb-0">
            Ringkasan capaian indikator peserta didik periode {{ \Carbon\Carbon::create($tahun, $bulan, 1)->translatedFormat('F Y') }}
        </p>
    </div>

    <a href="{{ route('rekap.export', ['bulan' => $bulan, 'tahun' => $tahun, 'kelas' => $kelasAktif]) }}" class="btn btn-primary px-4">
        <x-paud-icon name="download" size="17" />
        <span>Ekspor Excel</span>
    </a>
</div>

<div class="card-custom p-3 mb-4">
    <form action="{{ route('rekap.index') }}" method="GET" class="row g-2 align-items-center">
        @if(auth()->user()->role === 'admin')
        <div class="col-md-3">
            <label for="rekapKelasSelect" class="visually-hidden">Filter kelas</label>
            <select id="rekapKelasSelect" name="kelas" class="form-select bg-light">
                <option value="">Semua Kelas</option>
                <option value="Kelas A" {{ $kelasAktif == 'Kelas A' ? 'selected' : '' }}>Kelas A</option>
                <option value="Kelas B" {{ $kelasAktif == 'Kelas B' ? 'selected' : '' }}>Kelas B</option>
                <option value="Kelas C" {{ $kelasAktif == 'Kelas C' ? 'selected' : '' }}>Kelas C</option>
            </select>
        </div>
        @endif

        <div class="col-md-3">
            <label for="rekapBulanSelect" class="visually-hidden">Bulan</label>
            <select id="rekapBulanSelect" name="bulan" class="form-select bg-light">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create(null, $m, 1)->translatedFormat('F') }}
                    </option>
                @endfor
            </select>
        </div>

        <div class="col-md-3">
            <label for="rekapTahunSelect" class="visually-hidden">Tahun</label>
            <select id="rekapTahunSelect" name="tahun" class="form-select bg-light">
                @for($y = now()->year - 1; $y <= now()->year + 1; $y++)
                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>Tahun {{ $y }}</option>
                @endfor
            </select>
        </div>

        <div class="{{ auth()->user()->role === 'admin' ? 'col-md-3' : 'col-md-6' }}">
            <button type="submit" class="btn btn-primary w-100">
                <x-paud-icon name="filter" size="16" />
                <span>Terapkan</span>
            </button>
        </div>
    </form>
</div>

<!-- Ringkasan Statistik Rekap -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card-highlight-blue p-3 p-md-4 h-100">
            <div class="text-primary small fw-semibold mb-2">Ketercapaian Observasi</div>
            <div class="font-heading fw-bold fs-2 mb-1" style="color: #104973;">{{ $persenDinilai }}%</div>
            <div class="small" style="color: #16486E;">Murid terpantau bulan ini</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card-custom p-3 p-md-4 h-100">
            <div class="text-muted small fw-semibold mb-2">Capaian Optimal</div>
            <div class="font-heading fw-bold fs-2 text-success mb-1">{{ $rataRataOptimal }}%</div>
            <div class="small text-muted">Rata-rata skala BSH &amp; BSB</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card-custom p-3 p-md-4 h-100">
            <div class="text-muted small fw-semibold mb-2">Aspek Teraktif</div>
            <div class="font-heading fw-bold h5 text-dark mb-1 text-truncate" title="{{ $aspekTeraktif }}">{{ $aspekTeraktif }}</div>
            <div class="small text-muted">Paling sering diobservasi</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card-custom p-3 p-md-4 h-100">
            <div class="text-muted small fw-semibold mb-2">Perlu Pendampingan</div>
            <div class="font-heading fw-bold fs-2 text-danger mb-1">{{ $perluPendampingan }} anak</div>
            <div class="small text-muted">Memiliki catatan skala BB</div>
        </div>
    </div>
</div>

<!-- Tabel Rekap Penilaian Murid -->
<div class="card-custom overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4" width="5%">No</th>
                    <th width="27%">Nama Murid</th>
                    <th class="text-center" width="10%">BSB</th>
                    <th class="text-center" width="10%">BSH</th>
                    <th class="text-center" width="10%">MB</th>
                    <th class="text-center" width="10%">BB</th>
                    <th class="text-center" width="13%">Dominan</th>
                    <th class="text-end pe-4" width="15%">Optimal (%)</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $avatarColors = [
                        'bg-primary-subtle text-primary',
                        'bg-success-subtle text-success',
                        'bg-warning-subtle text-warning-emphasis',
                        'bg-info-subtle text-info-emphasis',
                    ];
                    $badges = [
                        'BB'  => 'bg-danger-subtle text-danger',
                        'MB'  => 'bg-warning-subtle text-warning-emphasis',
                        'BSH' => 'bg-success-subtle text-success',
                        'BSB' => 'bg-primary-subtle text-primary',
                        '-'   => 'bg-light text-muted border',
                    ];
                @endphp
                @forelse($rekapData as $idx => $row)
                    @php
                        $m = $row['murid'];
                        $words = explode(' ', trim($m->nama_lengkap));
                        $inisial = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                        $avatarClass = $avatarColors[$idx % count($avatarColors)];
                    @endphp
                    <tr>
                        <td class="ps-4 text-muted small">{{ $idx + 1 }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-initials {{ $avatarClass }}">
                                    {{ $inisial ?: '?' }}
                                </div>
                                <div>
                                    <a href="{{ route('murid.show', $m->id) }}" class="fw-bold text-dark text-decoration-none d-block">
                                        {{ $m->nama_lengkap }}
                                    </a>
                                    <span class="small text-muted">{{ $m->kelas ?? 'Kelas A' }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3">{{ $row['bsb'] }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-success-subtle text-success rounded-pill px-3">{{ $row['bsh'] }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-3">{{ $row['mb'] }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-danger-subtle text-danger rounded-pill px-3">{{ $row['bb'] }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge {{ $badges[$row['dominan']] ?? 'bg-secondary' }} rounded-pill px-3 py-1 fw-bold">
                                {{ $row['dominan'] }}
                            </span>
                        </td>
                        <td class="text-end pe-4 fw-bold text-dark">
                            {{ $row['persen_optimal'] }}%
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            Belum ada data murid untuk ditampilkan pada rekap ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
