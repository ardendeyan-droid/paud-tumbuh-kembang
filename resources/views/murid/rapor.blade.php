<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Perkembangan | {{ $murid->nama_lengkap }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'DM Sans', system-ui, -apple-system, sans-serif;
            background-color: #F7F6F2;
            color: #162B3D;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Nunito', system-ui, -apple-system, sans-serif;
        }
        .text-primary {
            color: #1B76B8 !important;
        }
        .bg-primary {
            background-color: #1B76B8 !important;
        }
        .btn-primary {
            background-color: #1B76B8;
            border-color: #1B76B8;
        }
        .progress-bar {
            background-color: #1B76B8;
        }
        .rapor-container {
            max-width: 960px;
            margin: 2rem auto;
        }
        .card-rapor {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #E5E2D9;
            box-shadow: 0 2px 10px rgba(22, 43, 61, 0.04);
        }
        .avatar-lg {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            background: #EAF4FC;
            color: #1B76B8;
            font-weight: 800;
            font-size: 1.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        @media print {
            body {
                background-color: #ffffff;
            }
            .no-print {
                display: none !important;
            }
            .rapor-container {
                max-width: 100%;
                margin: 0;
            }
            .card-rapor {
                box-shadow: none;
                border: 1px solid #CBD5E1;
            }
        }
    </style>
</head>
<body>

@php
    $sekolah = \App\Models\SekolahProfile::current();
    $records = isset($penilaianByAspek)
        ? $penilaianByAspek->flatten(1)->sortByDesc('tanggal_penilaian')
        : (isset($penilaians) ? $penilaians : $murid->penilaianHarians->sortByDesc('tanggal_penilaian'));
    $words = explode(' ', trim($murid->nama_lengkap));
    $inisial = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));

    $byAspek = isset($penilaianByAspek)
        ? $penilaianByAspek
        : $records->groupBy(fn($i) => $i->indikator?->aspek?->nama_aspek ?? 'Aspek Umum');
    $skorMap = ['BB' => 25, 'MB' => 50, 'BSH' => 75, 'BSB' => 100];

    $catatanTerbaru = $records->whereNotNull('catatan_observasi')->where('catatan_observasi', '!=', '')->take(3);
    $perluBimbingan = $records->whereIn('skala_penilaian', ['BB', 'MB'])->take(3);
@endphp

<div class="rapor-container px-3">
    <!-- Top Bar Tombol Aksi -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4 no-print">
        <div>
            <h1 class="h4 fw-bold mb-0">Laporan Perkembangan Individual</h1>
            <small class="text-muted">Ringkasan hasil observasi tumbuh kembang peserta didik</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('murid.show', $murid->id) }}" class="btn btn-light border px-3 d-inline-flex align-items-center gap-1">
                <x-paud-icon name="arrow-left" size="16" />
                <span>Kembali</span>
            </a>
            <a href="{{ route('murid.rapor.pdf', ['id' => $murid->id, 'bulan' => $bulanDipilih]) }}" class="btn btn-outline-primary px-3 d-inline-flex align-items-center gap-1">
                <x-paud-icon name="download" size="16" />
                <span>Download PDF</span>
            </a>
            <button onclick="window.print()" class="btn btn-primary px-4 d-inline-flex align-items-center gap-1">
                <x-paud-icon name="printer" size="16" />
                <span>Cetak</span>
            </button>
        </div>
    </div>

    <!-- Kop Sekolah & Identitas Murid -->
    <div class="card-rapor p-4 mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pb-3 mb-3 border-bottom">
            <div class="d-flex align-items-center gap-3">
                @if(file_exists(public_path('images/logo-paud.jpg')))
                    <div class="rounded-3 bg-white border p-1 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; overflow: hidden;">
                        <img src="{{ asset('images/logo-paud.jpg') }}" alt="Logo PAUD Sehat Cerdas Ceria" width="42" height="42" class="w-100 h-100" style="object-fit: contain;">
                    </div>
                @else
                    <div class="rounded-3 bg-primary text-white d-flex align-items-center justify-content-center" style="width: 46px; height: 46px;">
                        <x-paud-icon name="brand" size="24" />
                    </div>
                @endif
                <div>
                    <div class="fw-bold text-dark text-uppercase">{{ $sekolah->nama_sekolah }}</div>
                    <div class="small text-muted">
                        {{ $sekolah->alamat ?: 'Laporan Capaian Perkembangan Anak Usia Dini' }}
                        @if($sekolah->npsn) &bull; NPSN: {{ $sekolah->npsn }} @endif
                    </div>
                </div>
            </div>
            <div class="text-md-end small text-muted">
                <div>Tanggal Cetak: <strong>{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</strong></div>
                <div>Tahun Ajaran: <strong>{{ $sekolah->tahun_ajaran }}</strong></div>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="avatar-lg">{{ $inisial ?: '?' }}</div>
                <div>
                    <h2 class="h5 fw-bold text-dark mb-1">{{ $murid->nama_lengkap }}</h2>
                    <div class="small text-muted">
                        NISN: <strong>{{ $murid->nisn ?? '-' }}</strong> &bull;
                        Kelompok: <strong>{{ $murid->kelas ?? 'Kelas A' }}</strong> &bull;
                        Usia: <strong>{{ $murid->tanggal_lahir ? \Carbon\Carbon::parse($murid->tanggal_lahir)->age . ' Tahun' : '-' }}</strong>
                    </div>
                </div>
            </div>
            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2 fw-semibold">
                Total {{ $records->count() }} Observasi
            </span>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-7">
            <div class="card-rapor p-4 h-100">
                <h3 class="h6 fw-bold text-dark mb-1">Capaian Enam Aspek</h3>
                <p class="text-muted small mb-4">Persentase perkembangan berdasarkan skala indikator</p>

                @forelse($byAspek as $namaAspek => $items)
                    @php
                        $avg = round($items->avg(fn($i) => $skorMap[$i->skala_penilaian] ?? 0));
                    @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold text-dark">{{ $namaAspek }}</span>
                            <span class="fw-bold text-primary">{{ $avg }}%</span>
                        </div>
                        <div class="progress bg-light" style="height: 8px; border-radius: 10px;">
                            <div class="progress-bar" style="width: {{ $avg }}%; border-radius: 10px;"></div>
                        </div>
                    </div>
                @empty
                    <div class="text-muted small py-4 text-center">Belum ada data penilaian tercatat.</div>
                @endforelse
            </div>
        </div>

        <div class="col-md-5">
            <div class="card-rapor p-4 mb-3">
                <h3 class="h6 fw-bold text-dark mb-2">Catatan Guru</h3>
                @if($catatanTerbaru->isNotEmpty())
                    @foreach($catatanTerbaru as $ct)
                        <p class="small text-muted mb-2 bg-light p-2 rounded-3">
                            "{{ $ct->catatan_observasi }}"
                        </p>
                    @endforeach
                @else
                    <p class="small text-muted mb-0">
                        Ananda menunjukkan perkembangan yang baik dan aktif mengikuti kegiatan bermain sambil belajar di kelas.
                    </p>
                @endif
            </div>

            <div class="card-rapor p-4">
                <h3 class="h6 fw-bold text-dark mb-2">Fokus Stimulasi Lanjutan</h3>
                @forelse($perluBimbingan as $pb)
                    <div class="p-2 rounded-3 mb-2 small" style="background: #FEF6E6; border: 1px solid #F3D9A6;">
                        <div class="fw-semibold text-dark">{{ $pb->indikator->aspek->nama_aspek ?? 'Umum' }}</div>
                        <div class="text-muted" style="font-size: 0.76rem;">{{ $pb->indikator->deskripsi_indikator ?? '-' }}</div>
                    </div>
                @empty
                    <div class="p-2 rounded-3 small text-success d-flex align-items-center gap-2" style="background: #ECF7F0;">
                        <x-paud-icon name="check-circle" size="16" />
                        <span>Seluruh indikator yang diamati sudah mencapai target BSH atau BSB.</span>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="card-rapor overflow-hidden mb-4">
        <div class="p-4 pb-2">
            <h3 class="h6 fw-bold text-dark mb-0">Rincian Indikator yang Diamati</h3>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Tanggal</th>
                        <th>Aspek Perkembangan</th>
                        <th>Indikator</th>
                        <th class="text-center pe-4">Capaian</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $rec)
                        <tr>
                            <td class="ps-4 text-nowrap text-muted">{{ \Carbon\Carbon::parse($rec->tanggal_penilaian)->translatedFormat('d M Y') }}</td>
                            <td class="fw-semibold text-dark">{{ $rec->indikator->aspek->nama_aspek ?? '-' }}</td>
                            <td class="text-muted">{{ $rec->indikator->deskripsi_indikator ?? '-' }}</td>
                            <td class="text-center pe-4 fw-bold">{{ $rec->skala_penilaian }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Belum ada catatan observasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-rapor p-4">
        <div class="row text-center small">
            <div class="col-6">
                <div class="text-muted mb-5">Mengetahui,<br>Orang Tua / Wali Murid</div>
                <div class="fw-bold text-dark pt-3">({{ $murid->nama_orang_tua ?? '....................................' }})</div>
            </div>
            <div class="col-6">
                <div class="text-muted mb-5">Guru Kelas / Pendamping,<br>{{ $murid->kelas ?? 'Kelas A' }}</div>
                <div class="fw-bold text-dark pt-3">({{ isset($waliKelas) && $waliKelas ? $waliKelas->name : '....................................' }})</div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
