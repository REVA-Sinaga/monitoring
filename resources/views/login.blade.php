<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login | {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #1A3B5C;
            --secondary-color: #3498DB;
            --accent-color: #F1C40F;
            --background-color: #ECF0F1;
            --muted-color: #7F8C8D;
            --success-color: #27AE60;
            --danger-color: #E74C3C;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            color: #243746;
            background-color: var(--primary-color);
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-page {
            position: relative;
            display: flex;
            min-height: 100vh;
            overflow: hidden;
            background:
                radial-gradient(circle at 15% 20%, rgba(52, 152, 219, 0.42), transparent 28%),
                radial-gradient(circle at 80% 80%, rgba(241, 196, 15, 0.16), transparent 24%),
                linear-gradient(135deg, #102B44 0%, #1A3B5C 52%, #245A82 100%);
        }

        .login-page::before,
        .login-page::after {
            position: absolute;
            right: -10%;
            bottom: -16%;
            width: 72%;
            height: 42%;
            content: "";
            border: 2px solid rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            transform: rotate(-8deg);
        }

        .login-page::after {
            right: 20%;
            bottom: -24%;
            width: 82%;
            border-color: rgba(52, 152, 219, 0.15);
        }

        .login-shell {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: minmax(0, 1.1fr) minmax(420px, 0.9fr);
            width: 100%;
            min-height: 100vh;
        }

        .identity-panel {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: clamp(36px, 6vw, 88px);
            color: #fff;
        }

        .agency-brand {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .agency-logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 74px;
            width: 74px;
            height: 74px;
            padding: 8px;
            background-color: #fff;
            border: 3px solid rgba(255, 255, 255, 0.5);
            border-radius: 18px;
            box-shadow: 0 14px 32px rgba(8, 28, 46, 0.25);
        }

        .agency-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .agency-name {
            margin: 0;
            font-size: clamp(1rem, 1.8vw, 1.28rem);
            font-weight: 800;
            letter-spacing: 0.02em;
            line-height: 1.25;
            text-transform: uppercase;
        }

        .agency-division {
            margin-top: 5px;
            color: rgba(255, 255, 255, 0.72);
            font-size: 0.86rem;
        }

        .identity-content {
            max-width: 670px;
            margin: auto 0;
            padding: 50px 0;
        }

        .identity-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            padding: 8px 14px;
            color: #fff;
            background-color: rgba(52, 152, 219, 0.22);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .identity-title {
            max-width: 640px;
            margin: 0 0 22px;
            font-size: clamp(2rem, 4.2vw, 4.25rem);
            font-weight: 800;
            letter-spacing: -0.035em;
            line-height: 1.08;
        }

        .identity-title span {
            color: var(--accent-color);
        }

        .identity-description {
            max-width: 580px;
            margin: 0;
            color: rgba(255, 255, 255, 0.74);
            font-size: clamp(0.95rem, 1.4vw, 1.1rem);
            line-height: 1.75;
        }

        .identity-features {
            display: flex;
            flex-wrap: wrap;
            gap: 14px 24px;
            margin-top: 30px;
            padding: 0;
            list-style: none;
        }

        .identity-features li {
            display: flex;
            align-items: center;
            gap: 9px;
            color: rgba(255, 255, 255, 0.86);
            font-size: 0.86rem;
        }

        .identity-features i {
            color: var(--accent-color);
        }

        .identity-footer {
            color: rgba(255, 255, 255, 0.58);
            font-size: 0.78rem;
        }

        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px clamp(22px, 5vw, 72px);
            background-color: rgba(236, 240, 241, 0.98);
            box-shadow: -18px 0 48px rgba(8, 28, 46, 0.2);
        }

        .login-card {
            width: 100%;
            max-width: 470px;
            padding: clamp(28px, 4vw, 44px);
            background-color: #fff;
            border: 1px solid rgba(26, 59, 92, 0.08);
            border-radius: 24px;
            box-shadow: 0 22px 60px rgba(26, 59, 92, 0.12);
        }

        .mobile-brand {
            display: none;
            align-items: center;
            gap: 12px;
            margin-bottom: 26px;
        }

        .mobile-logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 52px;
            height: 52px;
            padding: 6px;
            background-color: #fff;
            border: 1px solid rgba(26, 59, 92, 0.1);
            border-radius: 13px;
            box-shadow: 0 7px 18px rgba(26, 59, 92, 0.1);
        }

        .mobile-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .login-heading {
            margin-bottom: 8px;
            color: var(--primary-color);
            font-size: clamp(1.7rem, 3vw, 2.2rem);
            font-weight: 800;
            letter-spacing: -0.025em;
        }

        .login-subheading {
            margin-bottom: 30px;
            color: var(--muted-color);
            line-height: 1.6;
        }

        .form-label {
            margin-bottom: 8px;
            color: var(--primary-color);
            font-size: 0.86rem;
            font-weight: 700;
        }

        .input-group {
            border: 1px solid #DDE5EA;
            border-radius: 12px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .input-group:focus-within {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.22rem rgba(52, 152, 219, 0.14);
        }

        .input-group.has-error {
            border-color: var(--danger-color);
        }

        .input-group-text,
        .form-control {
            min-height: 52px;
            background-color: #fff;
            border: 0;
        }

        .input-group-text {
            padding-left: 17px;
            color: var(--secondary-color);
            border-radius: 12px 0 0 12px;
        }

        .form-control {
            color: #243746;
            font-size: 0.92rem;
        }

        .form-control:focus {
            background-color: #fff;
            box-shadow: none;
        }

        .form-control::placeholder {
            color: #A9B5BD;
        }

        .password-toggle {
            min-width: 50px;
            color: var(--muted-color);
            background-color: #fff;
            border: 0;
            border-radius: 0 12px 12px 0;
        }

        .password-toggle:hover,
        .password-toggle:focus {
            color: var(--secondary-color);
        }

        .invalid-feedback {
            display: block;
            margin-top: 7px;
            font-size: 0.78rem;
        }

        .form-check-input:checked {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }

        .form-check-label {
            color: var(--muted-color);
            font-size: 0.84rem;
        }

        .login-button {
            min-height: 52px;
            color: #fff;
            background: linear-gradient(135deg, var(--primary-color), #245A82);
            border: 0;
            border-radius: 12px;
            font-weight: 700;
            box-shadow: 0 10px 24px rgba(26, 59, 92, 0.22);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .login-button:hover,
        .login-button:focus {
            color: #fff;
            background: linear-gradient(135deg, #14324E, var(--primary-color));
            box-shadow: 0 13px 28px rgba(26, 59, 92, 0.28);
            transform: translateY(-1px);
        }

        /* ============================================================
           TAMBAHAN: FORGOT PASSWORD SECTION
           ============================================================ */
        .forgot-password-section {
            margin-top: 20px;
            padding: 16px 18px;
            background: #FFF8E1;
            border: 1px solid #FFE082;
            border-radius: 12px;
            text-align: center;
        }

        .forgot-password-section .forgot-label {
            font-size: 13px;
            color: #6c757d;
            margin-bottom: 4px;
        }

        .forgot-password-section .forgot-label i {
            color: #F1C40F;
            margin-right: 4px;
        }

        .forgot-password-section .admin-contact {
            font-size: 14px;
            font-weight: 600;
            color: #1A3B5C;
        }

        .forgot-password-section .admin-contact i {
            color: #F1C40F;
            margin-right: 6px;
        }

        .forgot-password-section .admin-detail {
            font-size: 12px;
            color: #1A3B5C;
            margin-top: 4px;
        }

        .forgot-password-section .admin-detail i {
            margin-right: 4px;
        }

        .forgot-password-section .admin-detail .separator {
            margin: 0 8px;
            color: #BDBDBD;
        }

        .login-security {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 24px;
            color: var(--muted-color);
            font-size: 0.76rem;
            text-align: center;
        }

        .login-security i {
            color: var(--success-color);
        }

        .alert {
            border: 0;
            border-radius: 12px;
            font-size: 0.86rem;
        }

        @media (max-width: 991.98px) {
            .login-shell {
                grid-template-columns: 1fr;
            }

            .identity-panel {
                display: none;
            }

            .form-panel {
                min-height: 100vh;
                padding: 26px 18px;
                background:
                    radial-gradient(circle at 10% 10%, rgba(52, 152, 219, 0.12), transparent 25%),
                    var(--background-color);
                box-shadow: none;
            }

            .mobile-brand {
                display: flex;
            }
        }

        @media (max-width: 575.98px) {
            .login-card {
                padding: 26px 22px;
                border-radius: 18px;
            }

            .login-heading {
                font-size: 1.65rem;
            }
        }
    </style>
</head>

<body>
    <main class="login-page">
        <div class="login-shell">
            <!-- IDENTITY PANEL (KIRI) -->
            <section class="identity-panel" aria-label="Identitas aplikasi">
                <div class="agency-brand">
                    <div class="agency-logo" aria-hidden="true">
                        <img src="{{ asset('images/logo-bbws.png') }}"
                             alt="Logo BBWS Sumatera II"
                             style="width: 100%; height: 100%; object-fit: contain;">
                    </div>
                    <div>
                        <h2 class="agency-name">Balai Besar Wilayah Sungai Sumatera II</h2>
                        <div class="agency-division">Divisi Sungai dan Pantai 1</div>
                    </div>
                </div>

                <div class="identity-content">
                    <div class="identity-kicker">
                        <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                        Monitoring Lapangan 2026
                    </div>
                    <h1 class="identity-title">
                        Sistem Informasi <span>Monitoring Kegiatan Lapangan</span>
                    </h1>
                    <p class="identity-description">
                        Platform terintegrasi untuk perencanaan, pelaksanaan, dokumentasi,
                        dan pemantauan kegiatan sungai serta pantai di wilayah kerja
                        BBWS Sumatera II.
                    </p>

                    <ul class="identity-features">
                        <li>
                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                            Monitoring progres</li>
                        <li>
                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                            Dokumentasi lapangan</li>
                        <li>
                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                            Pelaporan terpusat</li>
                    </ul>
                </div>

                <div class="identity-footer">
                    &copy; 2026 BBWS Sumatera II. Sistem internal untuk pengguna berwenang.
                </div>
            </section>

            <!-- FORM PANEL (KANAN) -->
            <section class="form-panel">
                <div class="login-card">
                    <!-- Mobile Brand -->
                    <div class="mobile-brand">
                        <div class="mobile-logo" aria-hidden="true">
                            <img src="{{ asset('images/logo-bbws.png') }}"
                                 alt="Logo BBWS Sumatera II"
                                 style="width: 100%; height: 100%; object-fit: contain;">
                        </div>
                        <div>
                            <div class="fw-bold" style="color: var(--primary-color);">BBWS Sumatera II</div>
                            <div class="small text-muted">Monitoring Kegiatan Lapangan</div>
                        </div>
                    </div>

                    <h2 class="login-heading">Selamat Datang</h2>
                    <p class="login-subheading">
                        Masukkan akun Anda untuk mengakses sistem monitoring.
                    </p>

                    @if (session('success'))
                        <div class="alert alert-success d-flex align-items-start gap-2" role="alert">
                            <i class="bi bi-check-circle-fill flex-shrink-0" aria-hidden="true"></i>
                            <div>{{ session('success') }}</div>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger d-flex align-items-start gap-2" role="alert">
                            <i class="bi bi-exclamation-circle-fill flex-shrink-0" aria-hidden="true"></i>
                            <div>
                                <div class="fw-semibold">Login gagal</div>
                                <div>{{ $errors->first() }}</div>
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.process') }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <div class="input-group {{ $errors->has('email') ? 'has-error' : '' }}">
                                <span class="input-group-text">
                                    <i class="bi bi-envelope" aria-hidden="true"></i></span>
                                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="nama@bbws.com"
                                    autocomplete="email" autofocus required aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                                    @if ($errors->has('email')) aria-describedby="emailError" @endif>
                            </div>
                            @error('email')
                                <div id="emailError" class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group {{ $errors->has('password') ? 'has-error' : '' }}">
                                <span class="input-group-text">
                                    <i class="bi bi-lock" aria-hidden="true"></i></span>
                                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password"
                                    autocomplete="current-password" required aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                                    @if ($errors->has('password')) aria-describedby="passwordError" @endif>
                                <button type="button" id="togglePassword" class="password-toggle" aria-label="Tampilkan password" aria-pressed="false">
                                    <i class="bi bi-eye" aria-hidden="true"></i></button>
                            </div>
                            @error('password')
                                <div id="passwordError" class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1" @checked(old('remember'))>
                            <label class="form-check-label" for="remember">
                                Ingat saya pada perangkat ini</label>
                        </div>

                        <button type="submit" class="btn login-button w-100">
                            <i class="bi bi-box-arrow-in-right me-2" aria-hidden="true"></i>
                            Login</button>
                    </form>

                    <!-- ============================================================
                    TAMBAHAN: FORGOT PASSWORD - HUBUNGI ADMIN
                    ============================================================ -->
                    <div class="forgot-password-section">
                        <div class="forgot-label">
                            <i class="bi bi-question-circle"></i> Lupa sandi?
                        </div>
                        <div class="admin-contact">
                            <i class="bi bi-headset"></i> Hubungi Admin Divisi Sungai Pantai 1
                        </div>
                        <div class="admin-detail">
                            <i class="bi bi-envelope"></i> admin@bbws.com
                            <span class="separator">|</span>
                            <i class="bi bi-telephone"></i> (+62) 88261110513
                        </div>
                    </div>

                    <div class="login-security">
                        <i class="bi bi-shield-check" aria-hidden="true"></i>
                        <span>Akses dilindungi dan hanya untuk pengguna berwenang.</span>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.getElementById('togglePassword');
            const toggleIcon = toggleButton.querySelector('i');

            toggleButton.addEventListener('click', function() {
                const shouldShowPassword = passwordInput.type === 'password';

                passwordInput.type = shouldShowPassword ? 'text' : 'password';
                toggleButton.setAttribute('aria-pressed', shouldShowPassword ? 'true' : 'false');
                toggleButton.setAttribute(
                    'aria-label',
                    shouldShowPassword ? 'Sembunyikan password' : 'Tampilkan password'
                );
                toggleIcon.classList.toggle('bi-eye', !shouldShowPassword);
                toggleIcon.classList.toggle('bi-eye-slash', shouldShowPassword);
                passwordInput.focus();
            });
        });
    </script>
</body>

</html>