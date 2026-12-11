@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h1 class="h3 fw-bold mb-0">Daftar Murid</h1>
            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-bold">
                {{ $murids->count() }} anak
            </span>
        </div>
        <p class="text-muted small mb-0">
            @auth
            @if(auth()->user()->role === 'guru')
            Data peserta didik khusus kelompok <strong>{{ auth()->user()->kelas }}</strong>
            @else
            Kelola biodata, profil perkembangan, dan cetak rapor seluruh murid PAUD
            @endif
            @else
            Daftar peserta didik terdaftar
            @endauth
        </p>
    </div>

    @auth
    @if(auth()->user()->role === 'admin')
    <a href="{{ route('murid.create') }}" class="btn btn-primary px-4">
        <x-paud-icon name="plus" size="17" />
        <span>Tambah Murid</span>
    </a>
    @endif
    @endauth
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
    <x-paud-icon name="check-circle" size="18" />
    <span>{{ session('success') }}</span>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pemberitahuan"></button>
</div>
@endif

<!-- Bar Pencarian & Filter -->
<div class="card-custom p-3 mb-4">
    <form action="{{ route('murid.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="{{ (!auth()->check() || auth()->user()->role === 'admin') ? 'col-md-5' : 'col-md-7' }}">
            <label for="searchMuridInput" class="visually-hidden">Cari nama murid atau NISN</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted">
                    <x-paud-icon name="search" size="17" />
                </span>
                <input id="searchMuridInput" type="text" name="search" value="{{ request('search') }}" class="form-control border-start-0 bg-light" placeholder="Cari nama murid atau NISN...">
            </div>
        </div>

        @if(!auth()->check() || auth()->user()->role === 'admin')
        <div class="col-md-2">
            <label for="filterKelasMurid" class="visually-hidden">Filter kelas</label>
            <select id="filterKelasMurid" name="kelas" class="form-select bg-light">
                <option value="">Semua Kelas</option>
                <option value="Kelas A" {{ request('kelas') == 'Kelas A' ? 'selected' : '' }}>Kelas A</option>
                <option value="Kelas B" {{ request('kelas') == 'Kelas B' ? 'selected' : '' }}>Kelas B</option>
                <option value="Kelas C" {{ request('kelas') == 'Kelas C' ? 'selected' : '' }}>Kelas C</option>
            </select>
        </div>
        @endif

        <div class="col-md-2">
            <label for="filterGenderMurid" class="visually-hidden">Filter jenis kelamin</label>
            <select id="filterGenderMurid" name="jenis_kelamin" class="form-select bg-light">
                <option value="">Semua Gender</option>
                <option value="L" {{ request('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                <option value="P" {{ request('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan (P)</option>
            </select>
        </div>

        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100">
                <x-paud-icon name="filter" size="16" />
                <span>Terapkan</span>
            </button>
            @if(request()->anyFilled(['search', 'kelas', 'jenis_kelamin']))
            <a href="{{ route('murid.index') }}" class="btn btn-outline-secondary" title="Reset Filter" aria-label="Reset filter pencarian">
                <x-paud-icon name="reset" size="16" />
            </a>
            @endif
        </div>
    </form>
</div>

<!-- Tabel Data Murid -->
<div class="card-custom overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4" width="5%">No</th>
                    <th>Murid</th>
                    <th>Usia</th>
                    <th>Jenis Kelamin</th>
                    <th>Kelompok / Kelas</th>
                    <th>Orang Tua</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                $avatarColors = [
                'bg-primary-subtle text-primary',
                'bg-success-subtle text-success',
                'bg-warning-subtle text-warning-emphasis',
                'bg-info-subtle text-info-emphasis',
                'bg-danger-subtle text-danger',
                ];
                @endphp
                @forelse($murids as $index => $murid)
                @php
                $words = explode(' ', trim($murid->nama_lengkap));
                $inisial = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                $avatarClass = $avatarColors[$index % count($avatarColors)];
                @endphp
                <tr>
                    <td class="ps-4 text-muted small">{{ $index + 1 }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-initials {{ $avatarClass }}">
                                {{ $inisial ?: '?' }}
                            </div>
                            <div>
                                <a href="{{ route('murid.show', $murid->id) }}" class="fw-bold text-dark text-decoration-none d-block">
                                    {{ $murid->nama_lengkap }}
                                </a>
                                <span class="small text-muted">NISN: {{ $murid->nisn ?? '-' }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="small text-muted">
                        @if($murid->tanggal_lahir)
                        {{ \Carbon\Carbon::parse($murid->tanggal_lahir)->age }} tahun
                        @else
                        -
                        @endif
                    </td>
                    <td>
                        @if($murid->jenis_kelamin === 'L')
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3">Laki-laki</span>
                        @else
                        <span class="badge bg-danger-subtle text-danger rounded-pill px-3">Perempuan</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border px-3 py-1 rounded-pill">
                            {{ $murid->kelas ?? 'Kelas A' }}
                        </span>
                    </td>
                    <td class="small text-muted">{{ $murid->nama_orang_tua ?? '-' }}</td>
                    <td class="text-end pe-4">
                        <div class="d-inline-flex gap-1">
                            <a href="{{ route('murid.show', $murid->id) }}" class="btn btn-sm btn-outline-primary" title="Profil & Perkembangan">
                                <x-paud-icon name="person" size="15" />
                                <span>Profil</span>
                            </a>
                            @auth
                            <a href="{{ route('murid.rapor', $murid->id) }}" target="_blank" class="btn btn-sm btn-outline-success" title="Cetak Rapor PDF">
                                <x-paud-icon name="printer" size="15" />
                                <span>Rapor</span>
                            </a>
                            @if(auth()->user()->role === 'admin')
                            <a href="{{ route('murid.edit', $murid->id) }}" class="btn btn-sm btn-light border text-warning-emphasis" title="Edit Biodata" aria-label="Edit biodata {{ $murid->nama_lengkap }}">
                                <x-paud-icon name="pencil" size="15" />
                            </a>
                            <form action="{{ route('murid.destroy', $murid->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus murid ini beserta seluruh riwayat nilainya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border text-danger" title="Hapus Murid" aria-label="Hapus {{ $murid->nama_lengkap }}">
                                    <x-paud-icon name="trash" size="15" />
                                </button>
                            </form>
                            @endif
                            @endauth
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <div class="mb-2 text-primary opacity-75">
                            <x-paud-icon name="kids" size="34" />
                        </div>
                        Tidak ada data murid yang sesuai dengan pencarian atau filter.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection