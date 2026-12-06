<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') | PresensiQ</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #183B66;
            --primary: #3478C8;
            --light-blue: #EAF2FB;
            --background: #F7F9FC;
            --text: #202B3C;
            --muted: #718096;
            --border: #E5EAF1;
            --white: #FFFFFF;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
        }

        button, input, select, textarea {
            font: inherit;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 260px;
            height: 100vh;
            display: flex;
            flex-direction: column;
            padding: 24px 17px 18px;
            background: var(--navy);
            color: white;
            z-index: 100;
            transition: transform .25s ease;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 9px 24px;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 12px;
            background: var(--primary);
            font-family: 'Poppins', sans-serif;
            font-size: 23px;
            font-weight: 700;
        }

        .brand h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 19px;
        }

        .brand span {
            display: block;
            margin-top: 3px;
            color: #C9D8EA;
            font-size: 10px;
        }

        .nav-section-title {
            margin: 25px 10px 12px;
            color: #AFC3DA;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding-bottom: 15px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 44px;
            margin-bottom: 5px;
            padding: 11px 13px;
            border-radius: 9px;
            color: #DCE8F5;
            text-decoration: none;
            font-size: 12px;
            transition: .2s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: var(--primary);
            color: white;
        }

        .nav-icon {
            display: grid;
            place-items: center;
            width: 22px;
            font-size: 16px;
        }

        .nav-disabled {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 44px;
            margin-bottom: 5px;
            padding: 11px 13px;
            border-radius: 9px;
            color: #91A8C2;
            font-size: 12px;
            cursor: default;
        }

        .coming-soon {
            margin-left: auto;
            font-size: 9px;
            color: #AFC3DA;
        }

        .sidebar-bottom {
            flex-shrink: 0;
            padding-top: 13px;
            border-top: 1px solid rgba(255,255,255,.15);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 5px 14px;
        }

        .user-avatar {
            display: grid;
            place-items: center;
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #3478C8;
            color: white;
            font-weight: 700;
            font-size: 14px;
        }

        .user-details {
            min-width: 0;
        }

        .user-details strong {
            display: block;
            overflow: hidden;
            color: white;
            font-size: 12px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .user-details span {
            display: block;
            margin-top: 4px;
            color: #C9D8EA;
            font-size: 10px;
            text-transform: capitalize;
        }

        .logout-button {
            width: 100%;
            padding: 11px;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 8px;
            background: transparent;
            color: white;
            font-size: 12px;
            cursor: pointer;
            transition: .2s;
        }

        .logout-button:hover {
            background: rgba(255,255,255,.12);
        }

        .main {
            min-height: 100vh;
            margin-left: 260px;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 50;
            min-height: 75px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 35px;
            background: white;
            border-bottom: 1px solid var(--border);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .topbar h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 18px;
            color: var(--navy);
        }

        .topbar p {
            margin-top: 3px;
            color: #8793A3;
            font-size: 11px;
        }

        .topbar-date {
            color: var(--muted);
            font-size: 12px;
            white-space: nowrap;
        }

        .content {
            padding: 30px 35px;
        }

        .menu-toggle {
            display: none;
            width: 39px;
            height: 39px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: white;
            color: var(--navy);
            font-size: 20px;
            cursor: pointer;
        }

        .sidebar-overlay {
            display: none;
        }

        .alert {
            margin-bottom: 20px;
            padding: 13px 16px;
            border-radius: 9px;
            font-size: 13px;
        }

        .alert-success {
            background: #E8F7EE;
            color: #176B3A;
            border: 1px solid #C5EBD2;
        }

        .alert-error {
            background: #FDECEC;
            color: #A52A2A;
            border: 1px solid #F5CCCC;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                padding: 12px 18px;
            }

            .menu-toggle {
                display: block;
            }

            .content {
                padding: 23px 18px;
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 90;
                background: rgba(0,0,0,.4);
            }
        }

        @media (max-width: 420px) {
            .topbar-date {
                font-size: 10px;
            }

            .topbar h1 {
                font-size: 15px;
            }

            .topbar p {
                font-size: 10px;
            }
        }
    </style>

    @stack('styles')
    @include('components.ui.styles')
</head>

<body>

@php
    $user = auth()->user();
    $role = $user->role;

    $dashboardRoute = match ($role) {
        'admin' => 'admin.dashboard',
        'pengelola' => 'pengelola.dashboard',
        'mahasiswa' => 'mahasiswa.dashboard',
        default => 'login',
    };

    $menus = match ($role) {
        'admin' => [
            ['label' => 'Dashboard', 'icon' => '⌂', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
            ['label' => 'Data Mahasiswa', 'icon' => '♙', 'route' => 'admin.students.index', 'active' => 'admin.students.*'],
            ['label' => 'Nomor Seri', 'icon' => '▣', 'route' => 'admin.serial-numbers.index', 'active' => 'admin.serial-numbers.*'],
            ['label' => 'Data Pengelola', 'icon' => '♧', 'route' => 'admin.pengelola.index', 'active' => 'admin.pengelola.*'],
            ['label' => 'Data Praktikum', 'icon' => '▤', 'route' => 'admin.practicums.index', 'active' => 'admin.practicums.*'],
            ['label' => 'Periode Akademik', 'icon' => '▦', 'route' => 'admin.academic-periods.index', 'active' => 'admin.academic-periods.*'],
            ['label' => 'Kelas Praktikum', 'icon' => '▥', 'route' => 'admin.classes.index', 'active' => 'admin.classes.*'],
            ['label' => 'Pengaturan Akademik', 'icon' => '⚙', 'route' => 'admin.settings.index', 'active' => 'admin.settings.*'],
        ],
        'pengelola' => [
            ['label' => 'Dashboard', 'icon' => '⌂', 'route' => 'pengelola.dashboard', 'active' => 'pengelola.dashboard'],
            ['label' => 'Kelas yang Ditugaskan', 'icon' => '▦', 'route' => 'pengelola.classes.index', 'active' => 'pengelola.classes.*'],
            ['label' => 'Pertemuan Praktikum', 'icon' => '▤', 'route' => 'pengelola.meetings.index', 'active' => 'pengelola.meetings.*'],
            ['label' => 'Presensi Mahasiswa', 'icon' => '✓', 'route' => 'pengelola.attendances.index', 'active' => 'pengelola.attendances.*'],
            ['label' => 'Penilaian', 'icon' => '☆', 'route' => 'pengelola.grades.index', 'active' => 'pengelola.grades.*'],
        ],
        'mahasiswa' => [
            ['label' => 'Dashboard', 'icon' => '⌂', 'route' => 'mahasiswa.dashboard', 'active' => 'mahasiswa.dashboard'],
            ['label' => 'Informasi Kelas', 'icon' => '▦', 'route' => 'mahasiswa.classes.index', 'active' => 'mahasiswa.classes.*'],
            ['label' => 'Riwayat Presensi', 'icon' => '✓', 'route' => 'mahasiswa.attendances.index', 'active' => 'mahasiswa.attendances.*'],
            ['label' => 'Hasil Penilaian', 'icon' => '☆', 'route' => 'mahasiswa.grades.index', 'active' => 'mahasiswa.grades.*'],
        ],
        default => [],
    };
@endphp

<aside class="sidebar" id="sidebar">
    <div class="brand">
        <div class="brand-icon">P</div>
        <div>
            <h2>PresensiQ</h2>
            <span>Sistem Informasi Presensi Praktikum</span>
        </div>
    </div>

    <div class="nav-section-title">Menu Utama</div>

    <nav class="sidebar-nav">
        @foreach ($menus as $menu)
            @if (!empty($menu['route']) && \Illuminate\Support\Facades\Route::has($menu['route']))
                <a href="{{ route($menu['route']) }}"
                   class="nav-link {{ request()->routeIs($menu['active'] ?? '') ? 'active' : '' }}">
                    <span class="nav-icon">{{ $menu['icon'] }}</span>
                    <span>{{ $menu['label'] }}</span>
                </a>
            @else
                <div class="nav-disabled" title="Modul belum tersedia">
                    <span class="nav-icon">{{ $menu['icon'] }}</span>
                    <span>{{ $menu['label'] }}</span>
                    <span class="coming-soon">Segera</span>
                </div>
            @endif
        @endforeach
    </nav>

    <div class="sidebar-bottom">
        <div class="user-info">
            <div class="user-avatar">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="user-details">
                <strong>{{ $user->name }}</strong>
                <span>{{ $role }}</span>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">
                â†ª Keluar dari Sistem
            </button>
        </form>
    </div>
</aside>

<div class="sidebar-overlay" id="overlay"></div>

<main class="main">
    <header class="topbar">
        <div class="topbar-left">
            <button class="menu-toggle"
                    id="menuToggle"
                    type="button"
                    aria-label="Buka navigasi"
                    aria-expanded="false">
                â˜°
            </button>

            <div>
                <h1>@yield('page-title', 'Dashboard')</h1>
                <p>Sistem Informasi Presensi Praktikum</p>
            </div>
        </div>

        <div class="topbar-date">
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </header>

    <section class="content">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </section>
</main>

<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const menuToggle = document.getElementById('menuToggle');

    function closeSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
        menuToggle.setAttribute('aria-expanded', 'false');
    }

    function toggleSidebar() {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('show');

        menuToggle.setAttribute(
            'aria-expanded',
            sidebar.classList.contains('open') ? 'true' : 'false'
        );
    }

    menuToggle.addEventListener('click', toggleSidebar);
    overlay.addEventListener('click', closeSidebar);

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeSidebar();
        }
    });
</script>

@stack('scripts')

</body>
</html>

