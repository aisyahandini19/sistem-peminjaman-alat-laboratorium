<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | LabCare</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f7f7fc;
            color: #292642;
        }

        a {
            text-decoration: none;
        }

        .app {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            flex-shrink: 0;
            background: #23213f;
            color: white;
            padding: 27px 17px 20px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 1000;
        }

        .brand {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -.7px;
            margin: 0 10px 7px;
        }

        .brand span {
            color: #b9a9ff;
        }

        .brand-sub {
            font-size: 11px;
            color: #aaa9c6;
            margin: 0 10px 35px;
            line-height: 1.7;
        }

        .nav-title {
            color: #8988aa;
            font-size: 10px;
            font-weight: 700;
            margin: 17px 11px 10px;
            text-transform: uppercase;
            letter-spacing: 1.3px;
        }

        .nav a {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 12px 13px;
            border-radius: 10px;
            margin-bottom: 5px;
            color: #d5d3e8;
            font-size: 13px;
            font-weight: 500;
            transition: .2s ease;
        }

        .nav a:hover {
            background: #353252;
            color: white;
            transform: translateX(2px);
        }

        .nav a.active {
            background: #6652c9;
            color: white;
            box-shadow: 0 4px 12px #17152f55;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
            border-top: 1px solid #393752;
        }

        .sidebar-bottom form {
            margin: 0;
        }

        .logout {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border: 1px solid #494765;
            background: #2c2a49;
            color: #e5e2f4;
            padding: 12px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .logout:hover {
            background: #51416f;
            border-color: #7662b7;
            color: white;
        }

        /* MAIN CONTENT */
        .main {
            flex: 1;
            min-width: 0;
            margin-left: 250px;
            padding: 28px 32px;
        }

        /* HEADER */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 28px;
            padding: 19px 22px;
            background: white;
            border: 1px solid #eeedf5;
            border-radius: 15px;
            box-shadow: 0 4px 15px #29265308;
        }

        .page-heading {
            min-width: 0;
        }

        h1 {
            font-size: 24px;
            font-weight: 750;
            letter-spacing: -.4px;
            margin: 0 0 6px;
            color: #292642;
        }

        h2 {
            font-size: 17px;
            margin: 0 0 18px;
        }

        .muted {
            color: #9290a7;
            font-size: 12px;
            line-height: 1.6;
            margin: 0;
        }

        /* ADMIN PROFILE */
        .user-chip {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 8px 13px 8px 9px;
            border: 1px solid #eeebf7;
            border-radius: 12px;
            background: #fcfbff;
            flex-shrink: 0;
        }

        .user-avatar {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: linear-gradient(135deg, #7058c9, #a28be9);
            color: white;
            font-size: 16px;
            font-weight: 750;
        }

        .user-info {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .user-name {
            color: #302b4c;
            font-size: 12px;
            font-weight: 700;
        }

        .user-role {
            color: #8984a2;
            font-size: 10px;
            font-weight: 600;
            text-transform: capitalize;
        }

        /* WELCOME */
        .welcome {
            padding: 25px;
            border-radius: 17px;
            background: linear-gradient(110deg, #eae6ff, #faf9ff);
            border: 1px solid #e5e0fa;
            margin-bottom: 22px;
        }

        .welcome h2 {
            font-size: 21px;
            margin-bottom: 8px;
        }

        /* STATISTICS */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 22px;
        }

        .card {
            min-width: 0;
            background: white;
            border: 1px solid #edecf5;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 18px #29265308;
        }

        .stat-label {
            color: #85859e;
            font-size: 13px;
        }

        .stat-number {
            font-size: 29px;
            font-weight: 750;
            margin: 13px 0 7px;
        }

        .blue {
            color: #5575df;
        }

        .purple {
            color: #8163d6;
        }

        .green {
            color: #1a9b79;
        }

        .orange {
            color: #df8b3e;
        }

        /* CONTENT GRID */
        .content-grid {
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 18px;
        }

        .quick-links {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .quick-link {
            display: block;
            border: 1px solid #efedf8;
            border-radius: 12px;
            padding: 15px;
            color: #373451;
            background: #fcfbff;
            transition: .2s;
        }

        .quick-link:hover {
            border-color: #bcb1fa;
            background: #f5f2ff;
            transform: translateY(-2px);
        }

        .quick-link strong {
            display: block;
            margin-bottom: 7px;
            font-size: 14px;
        }

        .quick-link span {
            color: #8889a2;
            font-size: 12px;
        }

        /* TABLE */
        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th,
        td {
            text-align: left;
            padding: 13px 10px;
            border-bottom: 1px solid #efedf5;
            white-space: nowrap;
        }

        th {
            color: #8989a1;
            font-weight: 600;
        }

        .note {
            padding: 12px 14px;
            background: #f5f2ff;
            color: #6652b5;
            border-radius: 10px;
            font-size: 12px;
            line-height: 1.6;
            margin-top: 16px;
        }

        /* RESPONSIVE */
        @media(max-width: 1050px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .content-grid {
                grid-template-columns: 1fr;
            }

            .main {
                padding: 23px;
            }
        }

        @media(max-width: 650px) {
            .app {
                display: block;
            }

            .sidebar {
                width: 100%;
                padding: 18px;
            }

            .brand-sub {
                margin-bottom: 18px;
            }

            .nav {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 4px;
            }

            .nav-title {
                grid-column: 1 / -1;
            }

            .sidebar-bottom {
                padding-top: 12px;
            }

            .main {
                padding: 17px 13px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
                padding: 17px;
                gap: 15px;
            }

            h1 {
                font-size: 21px;
            }

            .user-chip {
                width: 100%;
            }

            .stats {
                gap: 10px;
            }

            .card {
                padding: 15px;
            }

            .stat-number {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>
    <div class="app">

        <aside class="sidebar">

            <div class="brand">⚗ Lab<span>Care</span></div>
            <p class="brand-sub">
                Sistem Peminjaman dan Pengelolaan Alat Laboratorium
            </p>


            <nav class="nav">
                <div class="nav-title">Menu utama</div>

                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('petugas.dashboard') }}"
                    class="{{ request()->routeIs('admin.dashboard', 'petugas.dashboard') ? 'active' : '' }}">
                    <span>▦</span> Dashboard
                </a>

                <a href="{{ url('/ruang-laboratorium') }}"
                    class="{{ request()->is('ruang-laboratorium*') ? 'active' : '' }}">
                    <span>▣</span> Ruang Laboratorium
                </a>

                <a href="{{ route('alat.index') }}" class="{{ request()->routeIs('alat.*') ? 'active' : '' }}">
                    <span>▤</span> Data Alat
                </a>

                <a href="{{ route('peminjaman.index') }}"
                    class="{{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                    <span>⇄</span> Peminjaman
                </a>

                <a href="{{ route('pengembalian.index') }}"
                    class="{{ request()->routeIs('pengembalian.*') ? 'active' : '' }}">
                    <span>↩</span> Pengembalian
                </a>

                <a href="{{ route('mahasiswa.index') }}"
                    class="{{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}">
                    <span>♙</span> Mahasiswa
                </a>

                <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                    <i class="fas fa-file-alt"></i>
                    <span>Laporan</span>
                </a>

                @if (auth()->user()->role === 'admin')
                    <div class="nav-title">Administrasi</div>

                    <a href="{{ route('admin.qr-code.index') }}"
                        class="{{ request()->routeIs('admin.qr-code.*') ? 'active' : '' }}">
                        <span>▦</span> QR Code Mahasiswa
                    </a>

                    {{-- <a href="#">
                        <span>⚙</span> Pengguna
                    </a> --}}
                @endif
            </nav>


            <div class="sidebar-bottom">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="logout" type="submit">
                        <span>↪</span> Keluar
                    </button>
                </form>
            </div>

        </aside>

        <main class="main">

            <header class="topbar">

                @unless (View::hasSection('hide-page-heading'))
                    <div class="page-heading">
                        <h1>@yield('heading', 'Dashboard')</h1>
                        <p class="muted">
                            Sistem pengelolaan alat laboratorium TIK
                        </p>
                    </div>
                @endunless

                <div class="user-chip">
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div class="user-info">
                        <span class="user-name">
                            {{ auth()->user()->name }}
                        </span>

                        <span class="user-role">
                            {{ ucfirst(auth()->user()->role) }} LabCare
                        </span>
                    </div>
                </div>

            </header>

            @yield('content')

        </main>
    </div>
</body>

</html>
