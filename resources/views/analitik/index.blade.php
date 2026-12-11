@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Grafik Perkembangan Anak</h1>
        <p class="text-muted small mb-0">
            Tren capaian indikator dan perbandingan perkembangan peserta didik tiap kelompok
        </p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        @if(auth()->user()->role === 'admin')
        <form action="{{ route('analitik.index') }}" method="GET" class="d-flex gap-2">
            <label for="analitikKelasSelect" class="visually-hidden">Filter kelompok belajar</label>
            <select id="analitikKelasSelect" name="kelas" class="form-select form-select-sm bg-white" onchange="this.form.submit()">
                <option value="">Semua Kelompok Belajar</option>
                <option value="Kelas A" {{ $kelasAktif == 'Kelas A' ? 'selected' : '' }}>Kelas A</option>
                <option value="Kelas B" {{ $kelasAktif == 'Kelas B' ? 'selected' : '' }}>Kelas B</option>
                <option value="Kelas C" {{ $kelasAktif == 'Kelas C' ? 'selected' : '' }}>Kelas C</option>
            </select>
        </form>
        @else
            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-bold">
                {{ $kelasAktif }}
            </span>
        @endif

        <a href="{{ route('rekap.export', ['kelas' => $kelasAktif]) }}" class="btn btn-primary btn-sm px-3 py-2">
            <x-paud-icon name="download" size="16" />
            <span>Unduh Laporan</span>
        </a>
    </div>
</div>

<!-- Ringkasan KPI -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card-highlight-blue p-3 p-md-4 h-100">
            <div class="text-primary small fw-semibold mb-2">Rata-rata Ketercapaian</div>
            <div class="font-heading fw-bold fs-2 mb-1" style="color: #104973;">{{ $rataOptimal }}%</div>
            <div class="small" style="color: #16486E;">Proporsi capaian BSH &amp; BSB</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card-custom p-3 p-md-4 h-100">
            <div class="text-muted small fw-semibold mb-2">Murid Terpantau</div>
            <div class="font-heading fw-bold fs-2 text-dark mb-1">{{ $muridTerpantau }} <span class="fs-6 fw-normal text-muted">/ {{ $totalMurid }}</span></div>
            <div class="small text-success fw-medium">{{ $persenPartisipasi }}% partisipasi observasi</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card-custom p-3 p-md-4 h-100">
            <div class="text-muted small fw-semibold mb-2">Aspek Tertinggi</div>
            <div class="font-heading fw-bold h6 text-dark mb-1 text-truncate" title="{{ $aspekTertinggi['nama'] ?? '-' }}">
                {{ $aspekTertinggi['nama'] ?? 'Belum ada data' }}
            </div>
            <div class="small text-primary fw-semibold">
                {{ $aspekTertinggi ? $aspekTertinggi['persen'] . '% rata-rata skor' : '-' }}
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card-custom p-3 p-md-4 h-100">
            <div class="text-muted small fw-semibold mb-2">Observasi Tercatat</div>
            <div class="font-heading fw-bold fs-2 text-dark mb-1">{{ $totalObservasi }}</div>
            <div class="small text-muted">Total catatan indikator</div>
        </div>
    </div>
</div>

<!-- Baris Tengah: Tren Capaian Sekolah & Capaian per Aspek -->
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card-custom p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h2 class="h6 fw-bold mb-1">Tren Capaian Sekolah</h2>
                    <p class="text-muted small mb-0">Persentase capaian optimal (BSH &amp; BSB) 6 bulan terakhir</p>
                </div>
                <span class="badge bg-primary-subtle text-primary">6 Bulan</span>
            </div>

            <div style="height: 240px;">
                <canvas id="trenCapaianChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-custom p-4 h-100">
            <h2 class="h6 fw-bold mb-1">Capaian per Aspek</h2>
            <p class="text-muted small mb-3">Rata-rata pencapaian indikator tiap aspek</p>

            <div class="d-flex flex-column gap-3">
                @forelse($capaianAspek as $asp)
                    <div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold text-dark text-truncate" style="max-width: 75%;" title="{{ $asp['nama'] }}">
                                {{ $asp['nama'] }}
                            </span>
                            <span class="fw-bold text-primary">{{ $asp['persen'] }}%</span>
                        </div>
                        <div class="progress bg-light" style="height: 8px; border-radius: 10px;">
                            <div class="progress-bar" style="width: {{ $asp['persen'] }}%; border-radius: 10px;"></div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted small">Belum ada aspek terdaftar.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Baris Bawah: Perbandingan Kelas & Catatan Ringkas -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card-custom p-4 h-100">
            <h2 class="h6 fw-bold mb-1">Perbandingan Kelompok Belajar</h2>
            <p class="text-muted small mb-4">Tingkat ketercapaian optimal berdasarkan kelompok belajar</p>

            <div class="d-flex flex-column gap-3">
                @foreach($perbandinganKelas as $pk)
                    <div class="p-3 rounded-3 border bg-light">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <span class="fw-bold text-dark small">{{ $pk['nama'] }}</span>
                                <span class="text-muted ms-2" style="font-size: 0.76rem;">({{ $pk['observasi'] }} observasi)</span>
                            </div>
                            <span class="fw-bold text-primary small">{{ $pk['persen'] }}%</span>
                        </div>
                        <div class="progress bg-white border" style="height: 8px; border-radius: 10px;">
                            <div class="progress-bar" style="width: {{ $pk['persen'] }}%; border-radius: 10px;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card-custom p-4 h-100">
            <h2 class="h6 fw-bold mb-1">Ringkasan Evaluasi Kelas</h2>
            <p class="text-muted small mb-3">Catatan ringkas berdasarkan data observasi yang tersimpan</p>

            <div class="d-flex flex-column gap-2">
                <div class="p-3 rounded-3" style="background-color: #ECF7F0; border: 1px solid #B7E2C7;">
                    <div class="fw-bold text-success small mb-1 d-flex align-items-center gap-1">
                        <x-paud-icon name="trend-up" size="16" />
                        <span>Perkembangan paling menonjol</span>
                    </div>
                    <p class="mb-0 text-success-emphasis" style="font-size: 0.8rem;">
                        @if($aspekTertinggi)
                            Aspek <strong>{{ $aspekTertinggi['nama'] }}</strong> mencatat capaian tertinggi dengan skor rata-rata <strong>{{ $aspekTertinggi['persen'] }}%</strong>.
                        @else
                            Mulai input penilaian harian untuk menampilkan analisis perkembangan anak.
                        @endif
                    </p>
                </div>

                <div class="p-3 rounded-3" style="background-color: #EAF4FC; border: 1px solid #BFE0F7;">
                    <div class="fw-bold text-primary small mb-1 d-flex align-items-center gap-1">
                        <x-paud-icon name="kids" size="16" />
                        <span>Cakupan pemantauan murid</span>
                    </div>
                    <p class="mb-0" style="font-size: 0.8rem; color: #16486E;">
                        Sebanyak <strong>{{ $muridTerpantau }} dari {{ $totalMurid }} murid ({{ $persenPartisipasi }}%)</strong> telah memiliki catatan observasi perkembangan.
                    </p>
                </div>

                <div class="p-3 rounded-3" style="background-color: #FEF6E6; border: 1px solid #F3D9A6;">
                    <div class="fw-bold text-warning-emphasis small mb-1 d-flex align-items-center gap-1">
                        <x-paud-icon name="sprout" size="16" />
                        <span>Fokus pendampingan bermain</span>
                    </div>
                    <p class="mb-0 text-warning-emphasis" style="font-size: 0.8rem;">
                        @if($muridPerluBimbingan > 0)
                            Terdapat <strong>{{ $muridPerluBimbingan }} murid</strong> yang masih memiliki indikator berstatus <strong>BB</strong> dan perlu pendampingan khusus.
                        @elseif($aspekPerluPerhatian)
                            Perbanyak kegiatan bermain pada aspek <strong>{{ $aspekPerluPerhatian['nama'] }}</strong> ({{ $aspekPerluPerhatian['persen'] }}%) untuk pemerataan capaian.
                        @else
                            Seluruh aspek perkembangan peserta didik berjalan seimbang.
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('trenCapaianChart');
        if (!ctx) return;

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($trenLabels) !!},
                datasets: [{
                    label: 'Capaian Optimal (%)',
                    data: {!! json_encode($trenValues) !!},
                    backgroundColor: [
                        '#CBE4F7',
                        '#CBE4F7',
                        '#CBE4F7',
                        '#CBE4F7',
                        '#8CC6EE',
                        '#1B76B8'
                    ],
                    hoverBackgroundColor: '#1B76B8',
                    borderRadius: 8,
                    barThickness: 32
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        grid: { color: '#EFECE5' },
                        ticks: {
                            callback: val => val + '%',
                            font: { size: 11 }
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11 } }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => ` Capaian Optimal: ${ctx.parsed.y}%`
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
