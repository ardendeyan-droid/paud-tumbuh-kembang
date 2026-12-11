<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | TumbuhKembang PAUD</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --sky-deep: #155B8E;
            --sky-primary: #1B76B8;
            --sky-primary-hover: #145D92;
            --sky-soft: #EAF4FC;
            --focus-ring: #8F5406;
            --cream-bg: #F7F6F2;
            --border-warm: #E5E2D9;
            --text-ink: #162B3D;
            --text-muted: #55697D;
            --radius: 8px;
        }

        body {
            font-family: 'DM Sans', system-ui, -apple-system, sans-serif;
            margin: 0;
            min-height: 100vh;
            background-color: var(--cream-bg);
            color: var(--text-ink);
        }

        h1,
        h2,
        h3,
        h4,
        .font-heading {
            font-family: 'Nunito', system-ui, -apple-system, sans-serif;
        }

        a[href],
        button:not(:disabled),
        label[for],
        input[type="checkbox"]:not(:disabled) {
            cursor: pointer;
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible {
            outline: 3px solid var(--focus-ring) !important;
            outline-offset: 2px;
        }

        .form-check {
            min-height: 44px;
            display: flex;
            align-items: center;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
        }

        /* Panel Kiri: Branding & Gambar Kelas PAUD */
        .login-left {
            width: 44%;
            background-color: var(--sky-deep);
            color: #ffffff;
            padding: 2.25rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-right: 1px solid rgba(16, 73, 115, 0.2);
        }

        .brand-badge {
            width: 44px;
            height: 44px;
            background-color: #ffffff;
            color: var(--sky-deep);
            border-radius: 10px;
            padding: 3px;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .brand-badge img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .login-photo-frame {
            background-color: #FAF8F2;
            border-radius: var(--radius);
            padding: 0.5rem;
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        .login-photo-wrap {
            position: relative;
            width: 100%;
            aspect-ratio: 4 / 3;
            border-radius: 6px;
            overflow: hidden;
            background-color: #E7F2FA;
        }

        .login-photo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .login-photo-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--sky-deep);
            padding: 1.5rem;
            text-align: center;
        }

        .login-photo-caption {
            padding: 0.6rem 0.4rem 0.15rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            color: #2A4359;
            font-size: 0.82rem;
            font-weight: 600;
        }

        /* Panel Kanan Form */
        .login-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.5rem;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: var(--radius);
            padding: 2rem;
            border: 1px solid var(--border-warm);
        }

        .mobile-banner-img {
            width: 100%;
            aspect-ratio: 16 / 9;
            object-fit: cover;
            border-radius: var(--radius);
            border: 1px solid var(--border-warm);
        }

        .form-control {
            min-height: 44px;
            padding: 0.6rem 0.9rem;
            border-color: #D5D0C5;
            font-size: 0.94rem;
            color: var(--text-ink);
        }

        .form-control:focus {
            border-color: var(--sky-primary);
            box-shadow: 0 0 0 3px rgba(27, 118, 184, 0.15);
        }

        .input-group-text {
            border-color: #D5D0C5;
            background-color: #F9F8F5;
            color: var(--text-muted);
        }

        .btn-login {
            background-color: var(--sky-primary);
            border-color: var(--sky-primary);
            color: #ffffff;
            font-weight: 700;
            border-radius: var(--radius);
            min-height: 46px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            transition: background-color 0.18s ease, border-color 0.18s ease;
        }

        .btn-login:hover,
        .btn-login:active {
            background-color: var(--sky-primary-hover) !important;
            border-color: var(--sky-primary-hover) !important;
            color: #ffffff !important;
        }

        .toggle-pw-btn {
            min-width: 44px;
            border-color: #D5D0C5;
            background-color: #F9F8F5;
            color: var(--text-muted);
        }

        @media (max-width: 991.98px) {
            .login-left {
                display: none;
            }

            .login-card {
                padding: 1.75rem 1.4rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>

<body>

    @php
    $profil = $profil ?? \App\Models\SekolahProfile::current();
    $loginImage = $profil->loginImageUrl();
    @endphp

    <div class="login-wrapper">
        <!-- Panel Kiri: Identitas Lembaga & Gambar PAUD -->
        <section class="login-left" aria-label="Informasi sekolah PAUD">
            <div class="d-flex align-items-center gap-3">
                <div class="brand-badge">
                    @if(file_exists(public_path('images/logo-paud.jpg')))
                    <img src="{{ asset('images/logo-paud.jpg') }}" alt="Logo PAUD Sehat Cerdas Ceria" width="38" height="38">
                    @else
                    <x-paud-icon name="brand" size="24" />
                    @endif
                </div>
                <div>
                    <div class="font-heading fw-bold fs-5 lh-1 text-white">{{ $profil->nama_sekolah }}</div>
                    <small style="font-size: 0.8rem; color: #BAE0FA;">Catatan Tumbuh Kembang Anak Usia Dini</small>
                </div>
            </div>

            <div class="my-auto py-4">
                <h1 class="font-heading fw-bold mb-2 text-white" style="font-size: 1.6rem; line-height: 1.3;">
                    Pemantauan Perkembangan Anak di Kelas
                </h1>
                <p class="mb-4" style="font-size: 0.95rem; max-width: 420px; color: #D7ECFA; line-height: 1.55;">
                    Catat hasil observasi harian, simpan foto karya murid, dan susun laporan capaian PAUD dengan rapi.
                </p>

                <!-- Frame Gambar PAUD (Bisa diganti dari menu Pengaturan Sekolah) -->
                <div class="login-photo-frame">
                    <div class="login-photo-wrap">
                        @if($loginImage)
                        <img src="{{ $loginImage }}"
                            alt="Ilustrasi kegiatan belajar dan bermain di {{ $profil->nama_sekolah }}"
                            width="1200"
                            height="900"
                            fetchpriority="high">
                        @else
                        <div class="login-photo-placeholder">
                            <x-paud-icon name="image" size="40" />
                            <div class="fw-bold mt-2">Slot Gambar Halaman Login</div>
                            <small class="text-muted">Unggah foto atau ilustrasi sekolah melalui menu Pengaturan Sekolah.</small>
                        </div>
                        @endif
                    </div>
                    <div class="login-photo-caption">
                        <span class="d-flex align-items-center gap-2">
                            <span style="color: #145D92;"><x-paud-icon name="school" size="18" /></span>
                            <span>{{ $profil->nama_sekolah }}</span>
                        </span>
                        <span class="text-muted fw-normal" style="font-size: 0.76rem;">Tahun Ajaran {{ $profil->tahun_ajaran }}</span>
                    </div>
                </div>
            </div>

            <div class="small" style="color: #BAE0FA;">
                &copy; {{ date('Y') }} {{ $profil->nama_sekolah }} | Kurikulum PAUD
            </div>
        </section>

        <!-- Panel Kanan: Form Masuk -->
        <main class="login-right">
            <div class="login-card">
                <div class="d-lg-none mb-3">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="brand-badge border">
                            @if(file_exists(public_path('images/logo-paud.jpg')))
                            <img src="{{ asset('images/logo-paud.jpg') }}" alt="Logo PAUD Sehat Cerdas Ceria" width="38" height="38">
                            @else
                            <x-paud-icon name="brand" size="22" />
                            @endif
                        </span>
                        <div>
                            <div class="font-heading fw-bold text-dark lh-1">{{ $profil->nama_sekolah }}</div>
                            <small class="text-muted">TumbuhKembang PAUD</small>
                        </div>
                    </div>
                    @if($loginImage)
                    <img src="{{ $loginImage }}"
                        alt="Suasana belajar {{ $profil->nama_sekolah }}"
                        class="mobile-banner-img"
                        width="800"
                        height="450">
                    @endif
                </div>

                <div class="mb-4">
                    <h2 class="font-heading fw-bold text-dark mb-1" style="font-size: 1.35rem;">Masuk ke Akun Guru</h2>
                    <p class="text-muted small mb-0">Gunakan email dan kata sandi yang terdaftar di sekolah.</p>
                </div>

                @if(session('error'))
                <div class="alert alert-danger border-0 small rounded-3 py-2 d-flex align-items-center gap-2" role="alert">
                    <x-paud-icon name="alert" size="18" />
                    <span>{{ session('error') }}</span>
                </div>
                @endif

                @if($errors->any())
                <div class="alert alert-danger border-0 small rounded-3 py-2" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="emailInput" class="form-label small fw-semibold text-dark">Email aktif</label>
                        <div class="input-group">
                            <span class="input-group-text border-end-0">
                                <x-paud-icon name="mail" size="18" />
                            </span>
                            <input type="email" id="emailInput" name="email" value="{{ old('email') }}"
                                class="form-control border-start-0" placeholder="nama@paud.sch.id" required autofocus>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="passwordInput" class="form-label small fw-semibold text-dark">Kata sandi</label>
                        <div class="input-group">
                            <span class="input-group-text border-end-0">
                                <x-paud-icon name="lock" size="18" />
                            </span>
                            <input type="password" name="password" id="passwordInput"
                                class="form-control border-start-0 border-end-0" placeholder="Masukkan kata sandi" required>
                            <button class="btn toggle-pw-btn border border-start-0" type="button"
                                aria-label="Tampilkan atau sembunyikan kata sandi" onclick="togglePassword()">
                                <span id="eyeShow"><x-paud-icon name="eye" size="18" /></span>
                                <span id="eyeHide" class="d-none"><x-paud-icon name="eye-off" size="18" /></span>
                            </button>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4 small">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="rememberMe">
                            <label class="form-check-label text-muted" for="rememberMe">Ingat saya</label>
                        </div>
                        <a href="{{ route('dashboard') }}" class="text-decoration-none fw-semibold" style="color: #145D92;">
                            Lihat Beranda
                        </a>
                    </div>

                    <button type="submit" class="btn btn-login w-100">
                        Masuk Sekarang
                    </button>
                </form>

                <div class="mt-4 pt-3 border-top d-flex align-items-center gap-2 small text-muted">
                    <span style="color: #145D92;"><x-paud-icon name="shield" size="17" /></span>
                    <span>Akses kelas otomatis menyesuaikan akun Guru atau Admin.</span>
                </div>
            </div>
        </main>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('passwordInput');
            const eyeShow = document.getElementById('eyeShow');
            const eyeHide = document.getElementById('eyeHide');
            if (input.type === 'password') {
                input.type = 'text';
                eyeShow.classList.add('d-none');
                eyeHide.classList.remove('d-none');
            } else {
                input.type = 'password';
                eyeShow.classList.remove('d-none');
                eyeHide.classList.add('d-none');
            }
        }
    </script>
</body>

</html>