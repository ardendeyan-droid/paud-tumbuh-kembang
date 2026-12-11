<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TumbuhKembang PAUD | Sistem Penilaian Perkembangan Anak')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-bg: #0E7490;
            --sidebar-deep: #0A5C73;
            --sidebar-text: #E0F7FA;
            --primary-blue: #0E7490;
            --primary-blue-hover: #0B5B72;
            --primary-blue-soft: #E0F2FE;
            --primary-blue-border: #BAE6FD;
            --accent-amber: #D97706;
            --accent-amber-soft: #FEF3C7;
            --accent-green: #15803D;
            --accent-green-soft: #DCFCE7;
            --accent-coral: #E11D48;
            --accent-coral-soft: #FFE4E6;
            --focus-ring: #D97706;
            --bg-body: #FBF9F4;
            --surface-card: #FFFFFF;
            --surface-subtle: #F7F3EA;
            --text-main: #162B3D;
            --text-muted: #55697D;
            --border-color: #EAE4D7;
            --radius: 12px;
            --sidebar-width: 248px;
            --bs-primary: #0E7490;
            --bs-primary-rgb: 14, 116, 144;
            --bs-link-color: #0B5B72;
            --bs-link-hover-color: #084457;
        }

        body {
            font-family: 'DM Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            min-height: 100vh;
            overflow-x: hidden;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        .font-heading {
            font-family: 'Nunito', system-ui, -apple-system, sans-serif;
            color: var(--text-main);
        }

        .h3 {
            font-size: 1.45rem;
        }

        .h6 {
            font-size: 1rem;
        }

        .text-muted {
            color: var(--text-muted) !important;
        }

        .text-primary {
            color: var(--primary-blue-hover) !important;
        }

        .text-danger {
            color: #A71D2A !important;
        }

        .text-success {
            color: #146C43 !important;
        }

        .text-info-emphasis {
            color: #0F6674 !important;
        }

        .bg-primary {
            background-color: var(--primary-blue) !important;
        }

        .bg-primary-subtle {
            background-color: var(--primary-blue-soft) !important;
        }

        .border-primary {
            border-color: var(--primary-blue) !important;
        }

        .bg-light {
            background-color: var(--surface-subtle) !important;
        }

        .progress-bar {
            background-color: var(--primary-blue);
        }

        /* Affordance & Keyboard Accessibility */
        a[href],
        button:not(:disabled),
        summary,
        select:not(:disabled),
        label[for],
        input[type="checkbox"]:not(:disabled),
        input[type="radio"]:not(:disabled),
        [role="button"] {
            cursor: pointer;
        }

        button:disabled,
        input:disabled,
        select:disabled,
        textarea:disabled {
            cursor: not-allowed;
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible,
        [tabindex]:focus-visible {
            outline: 3px solid var(--focus-ring) !important;
            outline-offset: 2px;
        }

        .paud-icon {
            display: inline-block;
            vertical-align: -0.18em;
            flex-shrink: 0;
        }

        /* Shared visual language: flat surfaces, one blue accent, calm spacing */
        .card-custom,
        .card-highlight-blue {
            border-radius: var(--radius);
            border: 1px solid var(--border-color);
            background-color: var(--surface-card);
            box-shadow: none;
        }

        .card-highlight-blue {
            background-color: var(--primary-blue-soft);
            border-color: var(--primary-blue-border);
        }

        .btn,
        .form-control,
        .form-select,
        .input-group-text,
        .alert {
            border-radius: var(--radius);
        }

        .btn {
            font-weight: 600;
            font-size: 0.88rem;
            min-height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .btn-sm {
            min-height: 36px;
            font-size: 0.82rem;
            border-radius: 6px;
        }

        .btn-primary {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
            color: #ffffff;
        }

        .btn-primary:hover,
        .btn-primary:active {
            background-color: var(--primary-blue-hover) !important;
            border-color: var(--primary-blue-hover) !important;
            color: #ffffff !important;
        }

        .btn-outline-primary {
            color: var(--primary-blue);
            border-color: var(--primary-blue-border);
            background-color: #ffffff;
        }

        .btn-outline-primary:hover {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
            color: #ffffff;
        }

        .form-control,
        .form-select {
            border-color: #D5D0C5;
            font-size: 0.92rem;
            min-height: 42px;
            color: var(--text-main);
        }

        .form-control-sm,
        .form-select-sm {
            min-height: 36px;
            font-size: 0.85rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(27, 118, 184, 0.14);
        }

        .alert {
            border: 1px solid var(--border-color);
            box-shadow: none;
        }

        .badge {
            border-radius: 6px;
            font-weight: 600;
        }

        .progress,
        .progress-bar {
            border-radius: 4px;
        }

        .table thead th {
            background-color: #F4F2EC;
            color: #3D5266;
            font-weight: 700;
            font-size: 0.78rem;
            border-bottom: 1px solid var(--border-color);
            padding-top: 0.7rem;
            padding-bottom: 0.7rem;
        }

        .table tbody td {
            padding-top: 0.7rem;
            padding-bottom: 0.7rem;
            border-bottom-color: #EFECE5;
        }

        .avatar-initials {
            width: 36px;
            height: 36px;
            border-radius: var(--radius);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.84rem;
            flex-shrink: 0;
        }

        .stat-row {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .stat-item {
            flex: 1 1 150px;
            padding-left: 1rem;
            border-left: 1px solid var(--border-color);
        }

        .stat-item:first-child {
            padding-left: 0;
            border-left: 0;
        }

        .stat-label {
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 0.2rem;
        }

        .stat-value {
            font-family: 'Nunito', system-ui, sans-serif;
            font-size: 1.55rem;
            font-weight: 700;
            line-height: 1.15;
        }

        .stat-note {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        .progress-track {
            height: 6px;
            background-color: var(--surface-subtle);
            border-radius: 99px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background-color: var(--primary-blue);
            border-radius: 99px;
        }

        .card-highlight-blue .progress-track {
            background-color: #ffffff;
        }

        .plain-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            min-height: 52px;
            padding: 0.65rem 0;
            border-bottom: 1px solid var(--border-color);
            text-decoration: none;
            color: var(--text-main);
        }

        .plain-link:last-child {
            border-bottom: 0;
        }

        .plain-link:hover .plain-link-title {
            color: var(--primary-blue);
        }

        .plain-link-title {
            font-weight: 700;
            font-size: 0.88rem;
        }

        .plain-link-note {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        .scale-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.45rem 0;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.84rem;
        }

        .scale-row:last-child {
            border-bottom: 0;
        }

        /* Sidebar */
        .sidebar-wrapper {
            width: var(--sidebar-width);
            background-color: var(--sidebar-bg);
            color: #ffffff;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            border-right: 1px solid var(--sidebar-deep);
            transition: transform 0.2s ease-in-out;
        }

        .sidebar-brand {
            padding: 1.1rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: #ffffff;
            background-color: var(--sidebar-deep);
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }

        .brand-logo-box {
            width: 44px;
            height: 44px;
            background-color: #ffffff;
            color: var(--sidebar-bg);
            border-radius: 10px;
            padding: 3px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .brand-logo-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .sidebar-menu {
            padding: 1rem 0.8rem;
            flex-grow: 1;
            overflow-y: auto;
        }

        .sidebar-label {
            font-size: 0.7rem;
            font-weight: 700;
            color: #A9D3EF;
            padding: 0 0.75rem;
            margin-bottom: 0.4rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            min-height: 42px;
            padding: 0.55rem 0.75rem;
            border-radius: var(--radius);
            color: var(--sidebar-text);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            margin-bottom: 0.15rem;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .sidebar-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.12);
        }

        .sidebar-link.active {
            background-color: #FEF3C7;
            color: #0A5C73;
            font-weight: 700;
            box-shadow: 0 2px 6px rgba(10, 92, 115, 0.18);
        }

        .sidebar-help-card {
            margin: 0.5rem 1.25rem 1rem;
            padding-top: 0.75rem;
            border-top: 1px solid rgba(255, 255, 255, 0.18);
        }

        .sidebar-logout-btn {
            min-height: 44px;
            background-color: transparent;
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: var(--radius);
            font-weight: 600;
            font-size: 0.86rem;
            transition: background-color 0.15s ease;
        }

        .sidebar-logout-btn:hover {
            background-color: #B93838;
            border-color: #B93838;
            color: #ffffff;
        }

        /* Main area */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.2s ease-in-out;
        }

        .main-wrapper>main.container-fluid {
            width: 100%;
            max-width: 1360px;
            margin-left: auto;
            margin-right: auto;
        }

        .topbar {
            min-height: 64px;
            background-color: var(--surface-card);
            border-bottom: 2px solid #FDE68A;
            padding: 0.5rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .mobile-menu-btn {
            min-width: 44px;
            min-height: 44px;
            padding: 0.4rem;
        }

        @media (max-width: 991.98px) {
            .sidebar-wrapper {
                transform: translateX(-100%);
            }

            .sidebar-wrapper.show {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-left: 0;
            }

            .sidebar-backdrop {
                position: fixed;
                inset: 0;
                background: rgba(16, 41, 64, 0.45);
                z-index: 1035;
                display: none;
            }

            .sidebar-backdrop.show {
                display: block;
            }

            .topbar {
                padding: 0.5rem 1rem;
            }

            .btn,
            .btn-sm,
            .form-control,
            .form-control-sm,
            .form-select,
            .form-select-sm {
                min-height: 44px;
            }

            .stat-item {
                padding-left: 0;
                border-left: 0;
                border-top: 1px solid var(--border-color);
                padding-top: 0.75rem;
            }

            .stat-item:first-child {
                border-top: 0;
                padding-top: 0;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
    @stack('styles')
</head>

<body>

    <!-- Backdrop Mobile -->
    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar(false)"></div>

    <!-- Sidebar Kiri PAUD -->
    <aside class="sidebar-wrapper" id="sidebarMenu" aria-label="Navigasi utama">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <div class="brand-logo-box">
                @if(file_exists(public_path('images/logo-paud.jpg')))
                <img src="{{ asset('images/logo-paud.jpg') }}" alt="Logo PAUD Sehat Cerdas Ceria" width="38" height="38">
                @else
                <x-paud-icon name="brand" size="24" />
                @endif
            </div>
            <div>
                <div class="font-heading fw-bold text-white lh-1" style="font-size: 1.02rem;">TumbuhKembang</div>
                <small class="d-block mt-1" style="font-size: 0.72rem; color: #BAE0FA;">Catatan Perkembangan PAUD</small>
            </div>
        </a>

        <nav class="sidebar-menu">
            <div class="sidebar-label">Menu Utama</div>

            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <x-paud-icon name="home" size="20" />
                <span>Beranda</span>
            </a>

            <a href="{{ route('murid.index') }}" class="sidebar-link {{ request()->routeIs('murid.*') ? 'active' : '' }}">
                <x-paud-icon name="kids" size="20" />
                <span>Data Murid</span>
            </a>

            @auth
            @if(in_array(auth()->user()->role, ['admin', 'guru']))
            <a href="{{ route('penilaian.index') }}" class="sidebar-link {{ request()->routeIs('penilaian.*') ? 'active' : '' }}">
                <x-paud-icon name="clipboard" size="20" />
                <span>Observasi Harian</span>
            </a>

            <a href="{{ route('rekap.index') }}" class="sidebar-link {{ request()->routeIs('rekap.*') ? 'active' : '' }}">
                <x-paud-icon name="report" size="20" />
                <span>Laporan &amp; Rekap</span>
            </a>

            <a href="{{ route('analitik.index') }}" class="sidebar-link {{ request()->routeIs('analitik.*') ? 'active' : '' }}">
                <x-paud-icon name="chart" size="20" />
                <span>Grafik Perkembangan</span>
            </a>
            @endif

            @if(auth()->user()->role === 'admin')
            <div class="sidebar-label mt-4">Administrasi</div>

            <a href="{{ route('aspek.index') }}" class="sidebar-link {{ request()->routeIs('aspek.*') ? 'active' : '' }}">
                <x-paud-icon name="blocks" size="20" />
                <span>Aspek &amp; Indikator</span>
            </a>

            <a href="{{ route('pengaturan.index') }}" class="sidebar-link {{ request()->routeIs('pengaturan.*', 'users.*') ? 'active' : '' }}">
                <x-paud-icon name="settings" size="20" />
                <span>Pengaturan Sekolah</span>
            </a>
            @endif
            @endauth
        </nav>

        <div class="sidebar-help-card">
            <div class="d-flex align-items-center gap-2 mb-1 text-white">
                <x-paud-icon name="book" size="16" />
                <span class="fw-bold small">Skala Penilaian PAUD</span>
            </div>
            <p class="mb-0" style="font-size: 0.72rem; line-height: 1.45; color: #D7ECFA;">
                <strong>BB</strong>: Belum Berkembang, <strong>MB</strong>: Mulai, <strong>BSH</strong>: Sesuai Harapan, <strong>BSB</strong>: Sangat Baik
            </p>
        </div>

        @auth
        <div class="p-3 border-top border-white border-opacity-10">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-logout-btn w-100 d-flex align-items-center justify-content-start gap-2 px-3 py-2">
                    <x-paud-icon name="logout" size="18" />
                    <span>Keluar Aplikasi</span>
                </button>
            </form>
        </div>
        @endauth
    </aside>

    <!-- Konten Kanan -->
    <div class="main-wrapper">
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light border d-lg-none mobile-menu-btn" type="button" id="sidebarToggleBtn"
                    aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="sidebarMenu"
                    onclick="toggleSidebar()">
                    <x-paud-icon name="list" size="22" />
                </button>
                <div class="d-none d-sm-flex align-items-center gap-2 text-muted small fw-medium">
                    <span class="text-primary"><x-paud-icon name="calendar" size="18" /></span>
                    <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                @auth
                @if(in_array(auth()->user()->role, ['admin', 'guru']))
                <a href="{{ route('penilaian.create') }}" class="btn btn-primary px-3 d-none d-md-inline-flex">
                    <x-paud-icon name="plus" size="17" />
                    <span>Catat Penilaian</span>
                </a>
                @endif

                <div class="d-flex align-items-center gap-2 ps-2 border-start">
                    @php
                    $namaUser = auth()->user()->name;
                    $inisialUser = strtoupper(substr($namaUser, 0, 2));
                    @endphp
                    <div class="avatar-initials bg-primary-subtle text-primary fw-bold">
                        {{ $inisialUser }}
                    </div>
                    <div class="lh-sm d-none d-sm-block">
                        <div class="fw-bold text-dark" style="font-size: 0.86rem;">{{ $namaUser }}</div>
                        <div class="text-muted" style="font-size: 0.74rem;">
                            {{ ucfirst(auth()->user()->role) }}{{ auth()->user()->kelas ? ' • ' . auth()->user()->kelas : '' }}
                        </div>
                    </div>
                </div>
                @else
                <a href="{{ route('login') }}" class="btn btn-primary px-3">
                    <x-paud-icon name="login" size="17" />
                    <span>Masuk Guru / Admin</span>
                </a>
                @endauth
            </div>
        </header>

        <main class="container-fluid px-3 px-md-4 py-4 flex-grow-1">
            @yield('content')
        </main>

        <footer class="px-3 px-md-4 py-3 text-center text-muted" style="font-size: 0.78rem; border-top: 1px solid var(--border-color);">
            &copy; {{ date('Y') }} TumbuhKembang &mdash; Sistem Catatan Perkembangan Anak PAUD
        </footer>
    </div>

    <!-- Modal Pratinjau Foto Bukti Karya (Global Lightbox) -->
    <div class="modal fade" id="modalPreviewFotoBukti" tabindex="-1" aria-labelledby="modalPreviewFotoTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-bottom">
                    <div>
                        <h2 class="h6 modal-title fw-bold mb-0" id="modalPreviewFotoTitle">Foto Bukti Karya</h2>
                        <small class="text-muted" id="modalPreviewFotoCaption"></small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup pratinjau foto"></button>
                </div>
                <div class="modal-body p-3 text-center" style="background-color: #F4F2EC;">
                    <img id="modalPreviewFotoImg"
                        src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw=="
                        alt="Pratinjau foto bukti karya"
                        class="img-fluid rounded-3" style="max-height: 72vh; object-fit: contain;">
                </div>
                <div class="modal-footer border-top justify-content-between">
                    <a id="modalPreviewFotoLink" href="#" target="_blank" rel="noopener" class="btn btn-sm btn-light border">
                        <span>Buka Ukuran Penuh</span>
                    </a>
                    <button type="button" class="btn btn-sm btn-primary px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function openFotoModal(imageUrl, captionText) {
            const modalEl = document.getElementById('modalPreviewFotoBukti');
            const imgEl = document.getElementById('modalPreviewFotoImg');
            const captionEl = document.getElementById('modalPreviewFotoCaption');
            const linkEl = document.getElementById('modalPreviewFotoLink');

            if (!modalEl || !imgEl) {
                return;
            }

            imgEl.src = imageUrl;
            imgEl.alt = captionText ? 'Foto bukti karya: ' + captionText : 'Foto bukti karya';
            if (captionEl) {
                captionEl.textContent = captionText || '';
            }
            if (linkEl) {
                linkEl.href = imageUrl;
            }

            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }

        function toggleSidebar(forceState) {
            const menu = document.getElementById('sidebarMenu');
            const backdrop = document.getElementById('sidebarBackdrop');
            const btn = document.getElementById('sidebarToggleBtn');
            const isOpen = typeof forceState === 'boolean' ? forceState : !menu.classList.contains('show');

            menu.classList.toggle('show', isOpen);
            backdrop.classList.toggle('show', isOpen);
            if (btn) {
                btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            }
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                toggleSidebar(false);
            }
        });
    </script>
    @stack('scripts')
</body>

</html>