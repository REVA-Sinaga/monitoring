<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') | {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://unpkg.com">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #1A3B5C;
            --secondary-color: #3498DB;
            --accent-color: #F1C40F;
            --background-color: #ECF0F1;
            --muted-color: #7F8C8D;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --sidebar-width: 270px;
            --navbar-height: 70px;
        }

        body {
            min-height: 100vh;
            overflow-x: hidden;
            color: #243746;
            background-color: var(--background-color);
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        a {
            text-decoration: none;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1030;
            width: var(--sidebar-width);
            color: #fff;
            background: linear-gradient(180deg, #1A3B5C 0%, #102b44 100%);
            box-shadow: 4px 0 18px rgba(16, 43, 68, 0.14);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            min-height: var(--navbar-height);
            padding: 12px 20px;
            color: #fff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 44px;
            width: 44px;
            height: 44px;
            margin-right: 12px;
            color: var(--primary-color);
            background-color: #fff;
            border-radius: 12px;
        }

        .brand-logo i {
            font-size: 1.55rem;
        }

        .brand-title {
            display: block;
            font-size: 0.88rem;
            font-weight: 700;
            line-height: 1.2;
        }

        .brand-subtitle {
            display: block;
            margin-top: 3px;
            color: rgba(255, 255, 255, 0.68);
            font-size: 0.7rem;
        }

        .sidebar-menu {
            height: calc(100vh - var(--navbar-height));
            padding: 18px 12px 28px;
            overflow-y: auto;
        }

        .sidebar-section {
            padding: 12px 14px 7px;
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.67rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 4px;
            padding: 11px 14px;
            color: rgba(255, 255, 255, 0.78);
            border-radius: 9px;
            font-size: 0.9rem;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .sidebar-link i {
            width: 20px;
            font-size: 1rem;
            text-align: center;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            color: #fff;
            background-color: rgba(52, 152, 219, 0.34);
        }

        .sidebar-link.active {
            box-shadow: inset 3px 0 0 var(--accent-color);
        }



        .app-wrapper {
            min-height: 100vh;
            margin-left: var(--sidebar-width);
        }

        .top-navbar {
            position: sticky;
            top: 0;
            z-index: 1020;
            min-height: var(--navbar-height);
            background-color: #fff;
            border-bottom: 1px solid rgba(26, 59, 92, 0.08);
            box-shadow: 0 3px 14px rgba(26, 59, 92, 0.06);
        }

        .navbar-user-name {
            max-width: 180px;
            overflow: hidden;
            font-size: 0.88rem;
            font-weight: 600;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .role-badge {
            color: var(--primary-color);
            background-color: rgba(52, 152, 219, 0.14);
            font-size: 0.67rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .profile-avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            overflow: hidden;
            color: #fff;
            background-color: var(--secondary-color);
            border-radius: 50%;
            font-size: 0.82rem;
            font-weight: 700;
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .notification-button {
            position: relative;
            width: 40px;
            height: 40px;
            color: var(--primary-color);
            background-color: rgba(52, 152, 219, 0.08);
            border: 0;
            border-radius: 50%;
        }

        .notification-button:hover,
        .notification-button:focus {
            color: #fff;
            background-color: var(--secondary-color);
        }

        .notification-badge {
            position: absolute;
            top: -4px;
            right: -5px;
            min-width: 19px;
            height: 19px;
            padding: 2px 5px;
            color: #fff;
            background-color: var(--danger-color);
            border: 2px solid #fff;
            border-radius: 10px;
            font-size: 0.62rem;
            font-weight: 700;
            line-height: 11px;
        }

        .notification-menu {
            width: min(370px, calc(100vw - 24px));
            padding: 0;
            overflow: hidden;
            border: 0;
            border-radius: 12px;
            box-shadow: 0 12px 35px rgba(26, 59, 92, 0.18);
        }

        .notification-header,
        .notification-footer {
            padding: 13px 16px;
            background-color: #fff;
        }

        .notification-header {
            border-bottom: 1px solid #edf1f4;
        }

        .notification-footer {
            border-top: 1px solid #edf1f4;
        }

        .notification-list {
            max-height: 360px;
            overflow-y: auto;
        }

        .notification-item {
            display: block;
            padding: 12px 16px;
            color: #243746;
            border-bottom: 1px solid #f0f3f5;
        }

        .notification-item:hover,
        .notification-item.unread {
            background-color: #f4f9fd;
        }

        .notification-title {
            margin-bottom: 3px;
            font-size: 0.84rem;
            font-weight: 700;
        }

        .notification-message {
            display: -webkit-box;
            margin-bottom: 4px;
            overflow: hidden;
            color: var(--muted-color);
            font-size: 0.78rem;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        .notification-time {
            color: var(--secondary-color);
            font-size: 0.7rem;
        }

        .main-content {
            padding: 24px;
        }

        .page-heading {
            margin-bottom: 20px;
        }

        .page-title {
            margin-bottom: 6px;
            color: var(--primary-color);
            font-size: 1.45rem;
            font-weight: 700;
        }

        .breadcrumb {
            margin-bottom: 0;
            font-size: 0.82rem;
        }

        .breadcrumb-item a {
            color: var(--secondary-color);
        }

        .breadcrumb-item.active {
            color: var(--muted-color);
        }

        .content-card {
            border: 0;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(26, 59, 92, 0.07);
        }

        .mobile-menu-button {
            color: var(--primary-color);
            background: transparent;
            border: 0;
            font-size: 1.5rem;
        }

        .offcanvas {
            width: var(--sidebar-width) !important;
            color: #fff;
            background: linear-gradient(180deg, #1A3B5C 0%, #102b44 100%);
        }

        .offcanvas .sidebar-menu {
            height: calc(100vh - var(--navbar-height));
        }

        .dropdown-item:active {
            background-color: var(--secondary-color);
        }

        

        @media (max-width: 767.98px) {
            .sidebar {
                display: none;
            }

            .app-wrapper {
                margin-left: 0;
            }

            .main-content {
                padding: 18px 14px;
            }

            .navbar-user-meta {
                display: none;
            }

            .page-title {
                font-size: 1.25rem;
            }
        }

/* ============================================================
   PERBAIKAN - CEK KOTAK SALING TINDIH
   ============================================================ */

/* --- 1. PASTIKAN SEMUA CARD TIDAK SALING TINDIH --- */
.row.g-3 .col-12,
.row.g-3 .col-md-4,
.row.g-3 .col-md-6,
.row.g-3 .col-xl-3 {
    display: flex;
    flex-wrap: wrap;
}

.row.g-3 .col-12 .card,
.row.g-3 .col-md-4 .card,
.row.g-3 .col-md-6 .card,
.row.g-3 .col-xl-3 .card {
    width: 100%;
    height: 100%;
    min-height: 100%;
    overflow: hidden;
}

/* --- 2. PASTIKAN CARD BODY TIDAK MELUAP --- */
.row.g-3 .col-12 .card .card-body,
.row.g-3 .col-md-4 .card .card-body,
.row.g-3 .col-md-6 .card .card-body,
.row.g-3 .col-xl-3 .card .card-body {
    width: 100%;
    overflow: hidden;
    word-wrap: break-word;
}

/* --- 3. PERBAIKI STATISTIK CARD --- */
.row.g-3 .col-12 .card .card-body .d-flex,
.row.g-3 .col-md-4 .card .card-body .d-flex,
.row.g-3 .col-md-6 .card .card-body .d-flex,
.row.g-3 .col-xl-3 .card .card-body .d-flex {
    display: flex !important;
    align-items: center !important;
    gap: 12px;
    flex-wrap: nowrap;
}

.row.g-3 .col-12 .card .card-body .d-flex .flex-grow-1,
.row.g-3 .col-md-4 .card .card-body .d-flex .flex-grow-1,
.row.g-3 .col-md-6 .card .card-body .d-flex .flex-grow-1,
.row.g-3 .col-xl-3 .card .card-body .d-flex .flex-grow-1 {
    flex: 1;
    min-width: 0;
}

/* --- 4. PERBAIKI GRAFIK --- */
#monthlyActivityChart,
#statusDistributionChart,
#chart {
    max-width: 100% !important;
    max-height: 100% !important;
}

/* --- 5. PERBAIKI TABEL --- */
.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.table {
    width: 100%;
    margin-bottom: 0;
}

/* --- 6. PERBAIKI KONTEN CARD --- */
.content-card {
    overflow: hidden;
}

.content-card .card-body {
    overflow: hidden;
}

/* --- 7. PERBAIKI LIST GROUP --- */
.list-group {
    overflow: hidden;
}

.list-group-item {
    overflow: hidden;
    word-wrap: break-word;
}

/* --- 8. PERBAIKI PROGRESS --- */
.progress {
    overflow: hidden;
}

.progress .progress-bar {
    overflow: hidden;
}

/* --- 9. PERBAIKI GAMBAR --- */
img {
    max-width: 100%;
    height: auto;
}

/* --- 10. PERBAIKI FLOAT & CLEAR --- */
.row.g-3::before,
.row.g-3::after {
    display: table;
    content: "";
}

.row.g-3::after {
    clear: both;
}

/* --- 11. PERBAIKI POSITION --- */
.sidebar {
    overflow-y: auto;
}

.app-wrapper {
    overflow-x: hidden;
}


/* ============================================================
   STAT CARD - PASTI SEJAJAR
   ============================================================ */
.stat-link {
    text-decoration: none !important;
    display: block !important;
    height: 100% !important;
    width: 100% !important;
}

.stat-card {
    background: #ffffff;
    border: 0;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(26, 59, 92, 0.07);
    transition: all 0.2s ease;
    height: 100% !important;
    min-height: 100px;
    display: flex !important;
    align-items: center !important;
    width: 100% !important;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 22px rgba(26, 59, 92, 0.12);
}

.stat-card-body {
    display: flex !important;
    align-items: center !important;
    gap: 14px;
    padding: 16px 18px;
    width: 100% !important;
    height: 100% !important;
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 11px;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-shrink: 0 !important;
}

.stat-icon i {
    font-size: 1.5rem;
    color: #ffffff;
}

.stat-info {
    flex: 1 1 0% !important;
    min-width: 0 !important;
}

.stat-number {
    font-size: 1.7rem;
    font-weight: 800;
    line-height: 1.2;
}

.stat-label {
    font-size: 0.8rem;
    font-weight: 600;
    color: #6c757d;
    line-height: 1.3;
}

.stat-desc {
    font-size: 0.68rem;
    color: #adb5bd;
    line-height: 1.2;
}

/* ============================================================
   RESPONSIVE
   ============================================================ */
@media (max-width: 991.98px) {
    .stat-card-body {
        padding: 14px 16px;
        gap: 12px;
    }
    .stat-icon {
        width: 44px !important;
        height: 44px !important;
    }
    .stat-icon i {
        font-size: 1.3rem !important;
    }
    .stat-number {
        font-size: 1.5rem !important;
    }
    .stat-label {
        font-size: 0.75rem !important;
    }
}

@media (max-width: 767.98px) {
    .stat-card-body {
        padding: 12px 14px;
        gap: 10px;
    }
    .stat-icon {
        width: 38px !important;
        height: 38px !important;
    }
    .stat-icon i {
        font-size: 1.1rem !important;
    }
    .stat-number {
        font-size: 1.3rem !important;
    }
    .stat-label {
        font-size: 0.7rem !important;
    }
    .stat-desc {
        font-size: 0.6rem !important;
    }
}

@media (max-width: 575.98px) {
    .stat-card-body {
        padding: 10px 12px;
        gap: 8px;
    }
    .stat-icon {
        width: 32px !important;
        height: 32px !important;
    }
    .stat-icon i {
        font-size: 0.9rem !important;
    }
    .stat-number {
        font-size: 1.1rem !important;
    }
    .stat-label {
        font-size: 0.62rem !important;
    }
    .stat-desc {
        font-size: 0.55rem !important;
    }
}


/* ============================================================
   INFO ITEM - DETAIL KEGIATAN
   ============================================================ */
.info-item {
    display: flex;
    flex-direction: column;
    padding: 4px 0;
}

.info-label {
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.04rem;
    color: #adb5bd;
    margin-bottom: 1px;
}

.info-value {
    font-size: 0.9rem;
    color: #243746;
    font-weight: 500;
}

.info-value.text-capitalize {
    text-transform: capitalize;
}

/* --- 12. PERBAIKI RESPONSIVE --- */
@media (max-width: 767.98px) {
    .row.g-3 .col-12 .card .card-body .d-flex,
    .row.g-3 .col-md-4 .card .card-body .d-flex,
    .row.g-3 .col-md-6 .card .card-body .d-flex,
    .row.g-3 .col-xl-3 .card .card-body .d-flex {
        flex-wrap: wrap !important;
        gap: 8px;
    }
}

@media (max-width: 575.98px) {
    .table-responsive {
        font-size: 0.75rem;
    }
}


    </style>

    @stack('styles')
</head>

<body>
    @php
        $user = auth()->user();
        $role = $user?->role;
        $roleLabel = match ($role) {
            'admin' => 'Admin',
            'pimpinan' => 'Pimpinan',
            'petugas' => 'Petugas',
            default => 'Pengguna',
        };
        $profileUrl = $role ? url("/{$role}/profil") : '#';
        $notificationUrl = $role ? url("/{$role}/notifikasi") : '#';
        $initials = collect(explode(' ', trim($user?->name ?? 'Pengguna')))
            ->filter()
            ->take(2)
            ->map(fn($word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('');

$adminMenus = [
    ['label' => 'Dashboard', 'icon' => 'bi-speedometer2', 'url' => '/admin/dashboard', 'pattern' => 'admin/dashboard'],
    [
        'label' => 'Semua Kegiatan',
        'icon' => 'bi-clipboard-data',
        'url' => '/admin/semua-kegiatan',
        'pattern' => ['admin/semua-kegiatan*', 'admin/kegiatan/detail/*'],
    ],
    ['label' => 'Buat Kegiatan', 'icon' => 'bi-plus-square', 'url' => '/admin/kegiatan/create', 'pattern' => 'admin/kegiatan/create'],
    ['label' => 'Kelola User', 'icon' => 'bi-people', 'url' => '/admin/users', 'pattern' => 'admin/users*'],
    ['section' => 'Laporan'],
    ['label' => 'Laporan Bulanan', 'icon' => 'bi-calendar-month', 'url' => '/admin/laporan/bulanan', 'pattern' => 'admin/laporan/bulanan*'],
    ['label' => 'Laporan Tahunan', 'icon' => 'bi-calendar3', 'url' => '/admin/laporan/tahunan', 'pattern' => 'admin/laporan/tahunan*'],
    [
        'label' => 'Laporan Per Petugas',
        'icon' => 'bi-person-lines-fill',
        'url' => '/admin/laporan/per-petugas',
        'pattern' => 'admin/laporan/per-petugas*',
    ],
    ['section' => 'Dokumentasi'],
    ['label' => 'Galeri', 'icon' => 'bi-images', 'url' => '/admin/galeri', 'pattern' => 'admin/galeri*'],
    ['label' => 'Kejadian Darurat', 'icon' => 'bi-exclamation-triangle', 'url' => '/admin/kejadian-darurat', 'pattern' => 'admin/kejadian-darurat*'],
];

$pimpinanMenus = [
    ['label' => 'Dashboard', 'icon' => 'bi-speedometer2', 'url' => '/pimpinan/dashboard', 'pattern' => 'pimpinan/dashboard'],
    ['label' => 'Izin Kegiatan', 'icon' => 'bi-clipboard-check', 'url' => '/pimpinan/izin-kegiatan', 'pattern' => 'pimpinan/izin-kegiatan*'],
    [
        'label' => 'Monitoring',
        'icon' => 'bi-graph-up-arrow',
        'url' => '/pimpinan/monitoring',
        'pattern' => ['pimpinan/monitoring*', 'pimpinan/kegiatan/detail/*'],
    ],
    ['section' => 'Laporan'],
    ['label' => 'Laporan Bulanan', 'icon' => 'bi-calendar-month', 'url' => '/pimpinan/laporan/bulanan', 'pattern' => 'pimpinan/laporan/bulanan*'],
    ['label' => 'Laporan Tahunan', 'icon' => 'bi-calendar3', 'url' => '/pimpinan/laporan/tahunan', 'pattern' => 'pimpinan/laporan/tahunan*'],
    [
        'label' => 'Laporan Per Petugas',
        'icon' => 'bi-person-lines-fill',
        'url' => '/pimpinan/laporan/per-petugas',
        'pattern' => 'pimpinan/laporan/per-petugas*',
    ],
    ['section' => 'Pemantauan'],
    ['label' => 'Galeri', 'icon' => 'bi-images', 'url' => '/pimpinan/galeri', 'pattern' => 'pimpinan/galeri*'],
    ['label' => 'Kejadian Darurat', 'icon' => 'bi-exclamation-triangle', 'url' => '/pimpinan/kejadian-darurat', 'pattern' => 'pimpinan/kejadian-darurat*'],
];

$petugasMenus = [
    ['label' => 'Dashboard', 'icon' => 'bi-speedometer2', 'url' => '/petugas/dashboard', 'pattern' => 'petugas/dashboard'],
    [
        'label' => 'Daftar Tugas',
        'icon' => 'bi-list-check',
        'url' => '/petugas/tugas',
        'pattern' => ['petugas/tugas*', 'petugas/kegiatan/detail/*', 'petugas/laporan/create/*', 'petugas/laporan/edit/*'],
    ],
    ['label' => 'Riwayat Laporan', 'icon' => 'bi-clock-history', 'url' => '/petugas/laporan/riwayat', 'pattern' => 'petugas/laporan/riwayat*'],
    ['label' => 'Galeri Saya', 'icon' => 'bi-images', 'url' => '/petugas/galeri', 'pattern' => 'petugas/galeri*'],
   
];




        $menus = match ($role) {
            'admin' => $adminMenus,
            'pimpinan' => $pimpinanMenus,
            'petugas' => $petugasMenus,
            default => [],
        };
    @endphp

    @auth
        <aside class="sidebar d-none d-md-block">
            <a href="{{ url("/{$role}/dashboard") }}" class="sidebar-brand">
                <span class="brand-logo">
                    <i class="bi bi-water"></i></span>
                <span>
                    <span class="brand-title">Monitoring Kegiatan</span>
                    <span class="brand-subtitle">BBWS Sumatera II</span></span>
            </a>

            <nav class="sidebar-menu" aria-label="Navigasi utama">
                <div class="sidebar-section">Menu Utama</div>
                @foreach ($menus as $menu)
                    @if (isset($menu['section']))
                        <div class="sidebar-section">{{ $menu['section'] }}</div>
                    @else
                        <a href="{{ url($menu['url']) }}" class="sidebar-link {{ request()->is(...(array) $menu['pattern']) ? 'active' : '' }}">
                            <i class="bi {{ $menu['icon'] }}"></i>
                            <span>{{ $menu['label'] }}</span>
                        </a>
                    @endif
                @endforeach

                <div class="sidebar-section">Akun</div>
                <a href="{{ $notificationUrl }}" class="sidebar-link {{ request()->is("{$role}/notifikasi*") ? 'active' : '' }}">
                    <i class="bi bi-bell"></i>
                    <span>Notifikasi</span>
                </a>
                <a href="{{ $profileUrl }}" class="sidebar-link {{ request()->is("{$role}/profil*") ? 'active' : '' }}">
                    <i class="bi bi-person-circle"></i>
                    <span>Profil</span>
                </a>
            </nav>
        </aside>

        <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
            <div class="sidebar-brand">
                <span class="brand-logo">
                    <i class="bi bi-water"></i></span>
                <span class="flex-grow-1">
                    <span class="brand-title" id="mobileSidebarLabel">Monitoring Kegiatan</span>
                    <span class="brand-subtitle">BBWS Sumatera II</span></span>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup menu"></button>
            </div>

            <nav class="sidebar-menu" aria-label="Navigasi mobile">
                <div class="sidebar-section">Menu Utama</div>
                @foreach ($menus as $menu)
                    @if (isset($menu['section']))
                        <div class="sidebar-section">{{ $menu['section'] }}</div>
                    @else
                        <a href="{{ url($menu['url']) }}" class="sidebar-link {{ request()->is(...(array) $menu['pattern']) ? 'active' : '' }}">
                            <i class="bi {{ $menu['icon'] }}"></i>
                            <span>{{ $menu['label'] }}</span>
                        </a>
                    @endif
                @endforeach

                <div class="sidebar-section">Akun</div>
                <a href="{{ $notificationUrl }}" class="sidebar-link {{ request()->is("{$role}/notifikasi*") ? 'active' : '' }}">
                    <i class="bi bi-bell"></i>
                    <span>Notifikasi</span>
                </a>
                <a href="{{ $profileUrl }}" class="sidebar-link {{ request()->is("{$role}/profil*") ? 'active' : '' }}">
                    <i class="bi bi-person-circle"></i>
                    <span>Profil</span>
                </a>
            </nav>
        </div>
    @endauth

    <div class="{{ auth()->check() ? 'app-wrapper' : '' }}">
        @auth
            <nav class="top-navbar navbar navbar-expand px-3 px-md-4">
                <div class="container-fluid px-0">
                    <button class="mobile-menu-button d-md-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar"
                        aria-controls="mobileSidebar" aria-label="Buka menu">
                        <i class="bi bi-list"></i></button>

                    <div class="d-none d-sm-block">
                        <span class="text-muted small">Sistem Informasi</span>
                        <div class="fw-semibold" style="color: var(--primary-color);">
                            Monitoring Kegiatan Lapangan
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 gap-md-3 ms-auto">
                        <div class="dropdown">
                            <button class="notification-button" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                                aria-label="Notifikasi">
                                <i class="bi bi-bell-fill"></i>
                                <span id="notificationBadge" class="notification-badge d-none">0</span></button>

                            <div class="dropdown-menu dropdown-menu-end notification-menu">
                                <div class="notification-header d-flex align-items-center justify-content-between">
                                    <span class="fw-bold">Notifikasi</span>
                                    <span id="notificationHeaderCount" class="badge text-bg-primary rounded-pill">0 baru</span>
                                </div>

                                <div id="notificationList" class="notification-list">
                                    <div class="py-4 text-center text-muted">
                                        <div class="spinner-border spinner-border-sm mb-2" role="status">
                                            <span class="visually-hidden">Memuat...</span>
                                        </div>
                                        <div class="small">Memuat notifikasi...</div>
                                    </div>
                                </div>

                                <div class="notification-footer text-center">
                                    <a href="{{ $notificationUrl }}" class="small fw-semibold">
                                        Lihat semua notifikasi
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="dropdown">
                            <button class="btn border-0 d-flex align-items-center gap-2 p-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="profile-avatar">
                                    @if ($user->foto_profile)
                                        <img src="{{ asset('storage/' . $user->foto_profile) }}" alt="Foto profil {{ $user->name }}">
                                    @else
                                        {{ $initials ?: 'P' }}
                                    @endif</span>
                                <span class="navbar-user-meta text-start">
                                    <span class="navbar-user-name d-block">{{ $user->name }}</span>
                                    <span class="badge role-badge">{{ $roleLabel }}</span></span>
                                <i class="bi bi-chevron-down small text-muted"></i></button>

                            <ul class="dropdown-menu dropdown-menu-end mt-2 shadow-sm border-0">
                                <li class="px-3 py-2">
                                    <div class="fw-semibold small">{{ $user->name }}</div>
                                    <div class="text-muted small">{{ $user->email }}</div></li>
                                <li>
                                    <hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="{{ $profileUrl }}">
                                        <i class="bi bi-person me-2"></i>Profil Saya
                                    </a></li>
                                <li>
                                    <a class="dropdown-item" href="{{ $notificationUrl }}">
                                        <i class="bi bi-bell me-2"></i>Notifikasi
                                    </a></li>
                                <li>
                                    <hr class="dropdown-divider"></li>
                                <li>
                                   <form method="POST" action="{{ url('/logout') }}">
    @csrf
    <button type="submit" class="dropdown-item text-danger">
        <i class="bi bi-box-arrow-right me-2"></i>Logout
    </button>
</form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>
        @endauth

        <main class="main-content">
            @auth
                <div class="page-heading">
                    <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
                   <!-- Di layout, breadcrumb sudah otomatis menampilkan Dashboard -->
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="{{ url("/{$role}/dashboard") }}">
                <i class="bi bi-house-door me-1"></i>Dashboard
            </a>
        </li>
        @hasSection('breadcrumb')
            @yield('breadcrumb')
        @else
            <li class="breadcrumb-item active" aria-current="page">
                @yield('page-title', 'Dashboard')
            </li>
        @endif
    </ol>
</nav>
                </div>
            @endauth

            @yield('content')
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    @auth
        <script>
            $(function() {
                const unreadUrl = @json(url('/notifikasi/unread'));
                const notificationPageUrl = @json($notificationUrl);
                const $badge = $('#notificationBadge');
                const $headerCount = $('#notificationHeaderCount');
                const $list = $('#notificationList');

                function escapeHtml(value) {
                    return $('<div>').text(value ?? '').html();
                }

                function formatNotificationItem(item) {
                    const title = escapeHtml(item.judul);
                    const message = escapeHtml(item.pesan);
                    const time = escapeHtml(item.waktu ?? item.created_at ?? '');
                    const itemUrl = item.url ? escapeHtml(item.url) : notificationPageUrl;
                    const unreadClass = item.is_dibaca ? '' : ' unread';

                    return `
                        <a href="${itemUrl}" class="notification-item${unreadClass}">
                            <div class="notification-title">${title}</div>
                            <div class="notification-message">${message}</div>
                            <div class="notification-time">
                                <i class="bi bi-clock me-1"></i>${time}
                            </div>
                        </a>
                    `;
                }

                function renderNotifications(response) {
                    const count = Number(response.count || 0);
                    const items = Array.isArray(response.items) ? response.items : [];

                    $badge.text(count > 99 ? '99+' : count);
                    $badge.toggleClass('d-none', count === 0);
                    $headerCount.text(`${count} baru`);

                    if (items.length === 0) {
                        $list.html(`
                            <div class="py-4 text-center text-muted">
                                <i class="bi bi-bell-slash fs-3 d-block mb-2"></i>
                                <span class="small">Belum ada notifikasi.</span>
                            </div>
                        `);
                        return;
                    }

                    $list.html(items.map(formatNotificationItem).join(''));
                }

                function loadNotifications() {
                    $.ajax({
                        url: unreadUrl,
                        method: 'GET',
                        dataType: 'json',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        success: renderNotifications,
                        error: function(xhr) {
                            if (xhr.status === 401 || xhr.status === 419) {
                                window.location.href = @json(url('/login'));
                                return;
                            }

                            $list.html(`
                                <div class="py-4 text-center text-muted">
                                    <i class="bi bi-cloud-slash fs-3 d-block mb-2"></i>
                                    <span class="small">Notifikasi belum dapat dimuat.</span>
                                </div>
                            `);
                        }
                    });
                }

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                loadNotifications();
                window.setInterval(loadNotifications, 30000);
            });
        </script>
    @endauth

    @stack('scripts')
</body>

</html>

