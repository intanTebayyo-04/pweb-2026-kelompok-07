
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | PresensiQ</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #F7F9FC;
            color: #202B3C;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100vh;
            padding: 25px 18px;
            background: #183B66;
            color: white;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 30px;
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #3478C8;
            border-radius: 11px;
            font-family: 'Poppins', sans-serif;
            font-size: 20px;
            font-weight: 700;
        }

        .brand h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 19px;
        }

        .brand span {
            display: block;
            margin-top: 2px;
            font-size: 10px;
            color: #C9D8EA;
        }

        .nav-label {
            margin: 28px 10px 12px;
            color: #AFC3DA;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 14px;
            margin-bottom: 6px;
            border-radius: 9px;
            color: #DCE8F5;
            text-decoration: none;
            font-size: 13px;
            transition: 0.2s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #3478C8;
            color: white;
        }

        .nav-icon {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        .sidebar-bottom {
            position: absolute;
            left: 18px;
            right: 18px;
            bottom: 24px;
        }

        .user-info {
            padding: 15px 10px;
            margin-bottom: 12px;
            border-top: 1px solid rgba(255,255,255,0.15);
        }

        .user-info strong {
            display: block;
            font-size: 13px;
        }

        .user-info span {
            display: block;
            margin-top: 5px;
            color: #C9D8EA;
            font-size: 11px;
            text-transform: capitalize;
        }

        .logout-button {
            width: 100%;
            padding: 11px;
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 8px;
            background: transparent;
            color: white;
            cursor: pointer;
            font-family: inherit;
            font-size: 12px;
        }

        .logout-button:hover {
            background: rgba(255,255,255,0.12);
        }

        .main {
            min-height: 100vh;
            margin-left: 260px;
        }

        .topbar {
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
            background: white;
            border-bottom: 1px solid #E8EDF3;
        }

        .topbar h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 18px;
            color: #183B66;
        }

        .topbar p {
            color: #8793A3;
            font-size: 11px;
        }

        .content {
            padding: 32px 35px;
        }

        .menu-toggle {
            display: none;
            padding: 7px 11px;
            border: 1px solid #DCE3EC;
            border-radius: 7px;
            background: white;
            color: #183B66;
            font-size: 20px;
            cursor: pointer;
        }

        .sidebar-overlay {
            display: none;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.25s;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                padding: 0 18px;
                gap: 12px;
            }

            .menu-toggle {
                display: block;
            }

            .content {
                padding: 24px 18px;
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 90;
                background: rgba(0,0,0,0.35);
            }
        }
    </style>
</head>

<body>

    @php
        $role = auth()->user()->role;

        $dashboardRoute = match ($role) {
            'admin' => 'admin.dashboard',
            'pengelola' => 'pengelola.dashboard',
            'mahasiswa' => 'mahasiswa.dashboard',
            default => 'login',
        };
    @endphp

    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <div class="brand-icon">P</div>
            <div>
                <h2>PresensiQ</h2>
                <span>Sistem Presensi Praktikum</span>
            </div>
        </div>

        <div class="nav-label">Menu Utama</div>

        <a href="{{ route($dashboardRoute) }}"
           class="nav-link {{ request()->routeIs($dashboardRoute) ? 'active' : '' }}">
            <span class="nav-icon">⌂</span>
            Dashboard
        </a>

        <div class="sidebar-bottom">
            <div class="user-info">
                <strong>{{ auth()->user()->name }}</strong>
                <span>{{ auth()->user()->role }}</span>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    ↪ Keluar dari Sistem
                </button>
            </form>
        </div>
    </aside>

    <div class="sidebar-overlay" id="overlay"></div>

    <main class="main">
        <header class="topbar">
            <div style="display:flex; align-items:center; gap:14px;">
                <button class="menu-toggle" id="menuToggle" type="button">
                    ☰
                </button>

                <div>
                    <h1>@yield('page-title', 'Dashboard')</h1>
                    <p>Sistem Informasi Presensi Praktikum</p>
                </div>
            </div>

            <div style="font-size:12px; color:#718096;">
                {{ now()->format('d/m/Y') }}
            </div>
        </header>

        <section class="content">
            @yield('content')
        </section>
    </main>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const menuToggle = document.getElementById('menuToggle');

        function toggleSidebar() {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('show');
        }

        menuToggle.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);
    </script>

</body>
</html>
