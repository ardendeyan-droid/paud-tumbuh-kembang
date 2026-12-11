<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Rapor Perkembangan - {{ $murid->nama_lengkap }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #162B3D;
            line-height: 1.45;
            margin: 0;
            padding: 16px 20px;
        }

        .kop-table {
            width: 100%;
            border-bottom: 2px solid #1B76B8;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }

        .kop-title {
            font-size: 15px;
            font-weight: bold;
            color: #1B76B8;
            text-transform: uppercase;
            margin: 0 0 2px 0;
        }

        .kop-sub {
            font-size: 10px;
            color: #5A6B7B;
            margin: 0;
        }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #1B76B8;
            margin: 14px 0 6px 0;
            border-left: 3px solid #1B76B8;
            padding-left: 8px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            background: #F7F9FC;
        }

        .info-table td {
            padding: 5px 8px;
            font-size: 11px;
            border: 1px solid #E2E8F0;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .data-table th {
            background-color: #1B76B8;
            color: #ffffff;
            text-align: left;
            padding: 6px 8px;
            font-size: 10px;
            border: 1px solid #1B76B8;
        }

        .data-table td {
            padding: 6px 8px;
            border: 1px solid #CBD5E1;
            font-size: 10.5px;
            vertical-align: top;
        }

        .badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 9.5px;
        }

        .badge-bsb {
            background: #DBEAFE;
            color: #1E40AF;
        }

        .badge-bsh {
            background: #DCFCE7;
            color: #166534;
        }

        .badge-mb {
            background: #FEF3C7;
            color: #92400E;
        }

        .badge-bb {
            background: #FEE2E2;
            color: #991B1B;
        }

        .ttd-table {
            width: 100%;
            margin-top: 24px;
        }

        .ttd-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            font-size: 11px;
        }

        .ttd-space {
            height: 56px;
        }
    </style>
</head>

<body>
    @php
    $sekolah = \App\Models\SekolahProfile::current();
    $records = $penilaianByAspek->flatten(1)->sortByDesc('tanggal_penilaian');
    $skorMap = ['BB' => 25, 'MB' => 50, 'BSH' => 75, 'BSB' => 100];
    $logoPath = public_path('images/logo-paud.jpg');
    $logoBase64 = file_exists($logoPath) ? 'data:image/jpeg;base64,' . base64_encode(file_get_contents($logoPath)) : null;
    @endphp

    <table class="kop-table">
        <tr>
            @if($logoBase64)
            <td style="width: 58px; vertical-align: middle;">
                <img src="{{ $logoBase64 }}" alt="Logo PAUD" style="width: 48px; height: 48px;">
            </td>
            @endif
            <td style="vertical-align: middle;">
                <p class="kop-title">{{ $sekolah->nama_sekolah }}</p>
                <p class="kop-sub">
                    {{ $sekolah->alamat ?: 'Laporan Capaian Perkembangan Anak Usia Dini' }}
                    @if($sekolah->npsn) &bull; NPSN: {{ $sekolah->npsn }} @endif
                </p>
            </td>
            <td style="text-align: right; vertical-align: middle; font-size: 10px; color: #5A6B7B;">
                <div><strong>LAPORAN PERKEMBANGAN ANAK</strong></div>
                <div>Tahun Ajaran: {{ $sekolah->tahun_ajaran }}</div>
                <div>Tanggal Cetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</div>
            </td>
        </tr>
    </table>

    <table class="info-table">
        <tr>
            <td style="width: 18%;"><strong>Nama Lengkap</strong></td>
            <td style="width: 32%;">{{ $murid->nama_lengkap }}</td>
            <td style="width: 18%;"><strong>Kelompok / Kelas</strong></td>
            <td style="width: 32%;">{{ $murid->kelas ?? 'Kelas A' }}</td>
        </tr>
        <tr>
            <td><strong>NISN</strong></td>
            <td>{{ $murid->nisn ?? '-' }}</td>
            <td><strong>Usia</strong></td>
            <td>{{ $murid->tanggal_lahir ? \Carbon\Carbon::parse($murid->tanggal_lahir)->age . ' Tahun' : '-' }}</td>
        </tr>
        <tr>
            <td><strong>Nama Orang Tua</strong></td>
            <td>{{ $murid->nama_orang_tua ?? '-' }}</td>
            <td><strong>Total Observasi</strong></td>
            <td>{{ $records->count() }} Catatan</td>
        </tr>
    </table>

    <div class="section-title">Ringkasan Capaian Enam Aspek Perkembangan</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%; text-align: center;">No</th>
                <th style="width: 45%;">Aspek Perkembangan</th>
                <th style="width: 20%; text-align: center;">Jumlah Observasi</th>
                <th style="width: 30%; text-align: center;">Rata-rata Capaian</th>
            </tr>
        </thead>
        <tbody>
            @forelse($penilaianByAspek as $namaAspek => $daftarNilai)
            @php
            $rata = round($daftarNilai->avg(fn($n) => $skorMap[$n->skala_penilaian] ?? 0));
            @endphp
            <tr>
                <td style="text-align: center;">{{ $loop->iteration }}</td>
                <td><strong>{{ $namaAspek }}</strong></td>
                <td style="text-align: center;">{{ $daftarNilai->count() }} catatan</td>
                <td style="text-align: center;"><strong>{{ $rata }}%</strong></td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center; color: #64748B;">Belum ada catatan observasi untuk peserta didik ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">Rincian Catatan Observasi Harian</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 14%;">Tanggal</th>
                <th style="width: 22%;">Aspek</th>
                <th style="width: 30%;">Indikator</th>
                <th style="width: 10%; text-align: center;">Skala</th>
                <th style="width: 24%;">Catatan Guru</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $item)
            @php
            $badgeClass = match($item->skala_penilaian) {
            'BSB' => 'badge-bsb',
            'BSH' => 'badge-bsh',
            'MB' => 'badge-mb',
            default => 'badge-bb',
            };
            @endphp
            <tr>
                <td>{{ \Carbon\Carbon::parse($item->tanggal_penilaian)->translatedFormat('d M Y') }}</td>
                <td>{{ $item->indikator?->aspek?->nama_aspek ?? 'Umum' }}</td>
                <td>{{ $item->indikator?->deskripsi_indikator ?? '-' }}</td>
                <td style="text-align: center;"><span class="badge {{ $badgeClass }}">{{ $item->skala_penilaian }}</span></td>
                <td>{{ $item->catatan_observasi ?: '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; color: #64748B;">Belum ada data penilaian harian.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <p style="font-size: 9.5px; color: #5A6B7B; margin-top: 4px;">
        <strong>Keterangan Skala:</strong> BB = Belum Berkembang, MB = Mulai Berkembang, BSH = Berkembang Sesuai Harapan, BSB = Berkembang Sangat Baik.
    </p>

    <table class="ttd-table">
        <tr>
            <td>
                Mengetahui,<br>
                Kepala {{ $sekolah->nama_sekolah }}
                <div class="ttd-space"></div>
                <strong>( ________________________ )</strong>
            </td>
            <td>
                Wali Kelompok {{ $murid->kelas ?? 'Kelas A' }},
                <div class="ttd-space"></div>
                <strong>{{ $waliKelas?->name ?? '( ________________________ )' }}</strong>
            </td>
        </tr>
    </table>
</body>

</html>