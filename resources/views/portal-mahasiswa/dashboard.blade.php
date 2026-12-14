<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa | LabCare</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f7f7fc;
            color: #29243b;
        }

        .dashboard {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            background: #ffffff;
            padding: 28px 20px;
            border-right: 1px solid #eeeaf6;
            position: fixed;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px;
            margin-bottom: 42px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            background: #6d35d5;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 800;
        }

        .brand h2 {
            font-size: 21px;
            color: #5125a8;
            font-weight: 800;
        }

        .brand p {
            font-size: 10px;
            color: #9690a5;
            margin-top: 3px;
        }

        .menu-title {
            font-size: 10px;
            font-weight: 700;
            color: #aaa4b7;
            letter-spacing: 1.2px;
            padding: 0 12px;
            margin-bottom: 13px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            border-radius: 11px;
            color: #777187;
            font-size: 13px;
            font-weight: 600;
        }

        .menu-item.active {
            background: #f0eaff;
            color: #6832ce;
        }

        .menu-icon {
            width: 20px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 17px 12px;
            border-top: 1px solid #eeeaf6;
        }

        .quick-item {
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .quick-item:hover {
            border-color: #c9b5f5;
            transform: translateY(-3px);
        }

        .sidebar-bottom p {
            color: #a29caf;
            font-size: 10px;
            line-height: 1.7;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 250px;
            width: calc(100% - 250px);
            padding: 32px 38px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .topbar h3 {
            font-size: 19px;
            font-weight: 800;
        }

        .topbar p {
            color: #9690a5;
            font-size: 12px;
            margin-top: 5px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 11px;
            background: white;
            padding: 9px 15px;
            border-radius: 13px;
            border: 1px solid #eeeaf6;
        }

        .profile-avatar {
            width: 36px;
            height: 36px;
            background: #eee6ff;
            color: #6934cc;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        .profile h4 {
            font-size: 12px;
        }

        .profile p {
            font-size: 10px;
            color: #9992a8;
            margin-top: 3px;
        }

        /* WELCOME BANNER */
        .welcome-banner {
            background: linear-gradient(115deg, #5122a8, #7440d5, #9670ed);
            border-radius: 20px;
            padding: 32px 35px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            overflow: hidden;
            position: relative;
            margin-bottom: 27px;
            min-height: 190px;
        }

        .welcome-text {
            position: relative;
            z-index: 2;
        }

        .welcome-label {
            display: inline-block;
            background: rgba(255, 255, 255, .16);
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 10px;
            margin-bottom: 15px;
        }

        .welcome-text h1 {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .welcome-text p {
            font-size: 12px;
            color: #eee5ff;
            line-height: 1.8;
        }

        .student-info {
            display: flex;
            gap: 18px;
            margin-top: 17px;
            font-size: 11px;
            color: #f1eaff;
            flex-wrap: wrap;
        }

        .welcome-illustration {
            font-size: 90px;
            margin-right: 35px;
            opacity: .9;
        }

        /* STATISTICS */
        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .section-heading h2 {
            font-size: 16px;
            font-weight: 800;
        }

        .section-heading p {
            color: #a19bad;
            font-size: 11px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
            margin-bottom: 29px;
        }

        .stat-card {
            background: white;
            border: 1px solid #eeeaf6;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(49, 27, 89, .025);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .purple {
            background: #f0eaff;
        }

        .blue {
            background: #e8f2ff;
        }

        .green {
            background: #e6f8ef;
        }

        .orange {
            background: #fff1e5;
        }

        .stat-card h3 {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .stat-card p {
            font-size: 11px;
            color: #9993a7;
        }

        /* LOWER CONTENT */
        .content-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 18px;
        }

        .content-card {
            background: white;
            border: 1px solid #eeeaf6;
            border-radius: 16px;
            padding: 22px;
        }

        .content-card h3 {
            font-size: 14px;
            margin-bottom: 7px;
        }

        .content-subtitle {
            font-size: 11px;
            color: #a19bad;
            margin-bottom: 20px;
        }

        .info-item {
            display: flex;
            gap: 13px;
            align-items: flex-start;
            padding: 14px 0;
            border-bottom: 1px solid #f1eef6;
        }

        .info-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .info-icon {
            width: 37px;
            height: 37px;
            border-radius: 11px;
            background: #f0eaff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .info-item h4 {
            font-size: 11px;
            margin-bottom: 5px;
        }

        .info-item p {
            font-size: 10px;
            color: #9993a7;
            line-height: 1.6;
        }

        .quick-menu {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .quick-item {
            padding: 17px 12px;
            border: 1px solid #eeeaf6;
            border-radius: 13px;
            text-align: center;
            background: #fdfcff;
        }

        .quick-item span {
            font-size: 24px;
            display: block;
            margin-bottom: 9px;
        }

        .quick-item h4 {
            font-size: 10px;
            color: #625a70;
        }

        .bottom-banner {
            margin-top: 20px;
            background: #f0eaff;
            border-radius: 14px;
            padding: 17px 20px;
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .bottom-banner span {
            font-size: 23px;
        }

        .bottom-banner h4 {
            color: #5428a9;
            font-size: 11px;
            margin-bottom: 4px;
        }

        .bottom-banner p {
            color: #81749d;
            font-size: 10px;
            line-height: 1.6;
        }

        .footer {
            text-align: center;
            color: #aaa4b5;
            font-size: 10px;
            margin-top: 28px;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 75px;
                padding: 22px 10px;
            }

            .brand {
                justify-content: center;
                padding: 0;
            }

            .brand-text,
            .menu-title,
            .menu-label,
            .sidebar-bottom {
                display: none;
            }

            .menu-item {
                justify-content: center;
                padding: 14px 5px;
            }

            .main-content {
                margin-left: 75px;
                width: calc(100% - 75px);
                padding: 25px 20px;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }

            .welcome-illustration {
                font-size: 65px;
                margin-right: 5px;
            }
        }


        /* LOGOUT BUTTON */
        .logout-button {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #f5e2e5;
            border-radius: 11px;
            background: #fff5f6;
            color: #dc5265;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all .25s ease;
            text-align: left;
        }

        .logout-button:hover {
            background: #ffe8eb;
            border-color: #f4c6ce;
            transform: translateX(3px);
        }

        .logout-icon {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        .sidebar-bottom form {
            margin-bottom: 12px;
        }

        @media (max-width: 550px) {
            .main-content {
                padding: 20px 14px;
            }

            .topbar {
                align-items: flex-start;
                gap: 12px;
            }

            .topbar h3 {
                font-size: 16px;
            }

            .profile {
                padding: 7px;
            }

            .profile-info {
                display: none;
            }

            .welcome-banner {
                padding: 24px 20px;
            }

            .welcome-text h1 {
                font-size: 20px;
            }

            .welcome-illustration {
                display: none;
            }

            .stats-grid {
                gap: 10px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-card h3 {
                font-size: 21px;
            }

            .student-info {
                flex-direction: column;
                gap: 7px;
            }
        }
    </style>
</head>

<body>

    <div class="dashboard">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="brand">
                <div class="brand-icon">L</div>
                <div class="brand-text">
                    <h2>LabCare</h2>
                    <p>LABORATORY MANAGEMENT</p>
                </div>
            </div>

            <div class="menu-title">MENU UTAMA</div>
            <nav class="menu">

                {{-- BERANDA --}}
                <a href="{{ route('portal.mahasiswa.dashboard') }}"
                    class="menu-item {{ request()->routeIs('portal.mahasiswa.dashboard') ? 'active' : '' }}">
                    <span class="menu-icon">
                        <i class="fa-solid fa-house"></i>
                    </span>
                    <span class="menu-label">Beranda</span>
                </a>

                {{-- PEMINJAMAN ALAT --}}
                <a href="{{ route('portal.mahasiswa.peminjaman') }}"
                    class="menu-item {{ request()->routeIs('portal.mahasiswa.peminjaman*') ? 'active' : '' }}">
                    <span class="menu-icon">
                        <i class="fa-solid fa-box"></i>
                    </span>
                    <span class="menu-label">Peminjaman Alat</span>
                </a>

                {{-- PENGEMBALIAN --}}
                <a href="{{ route('portal.mahasiswa.pengembalian') }}"
                    class="menu-item {{ request()->routeIs('portal.mahasiswa.pengembalian*') ? 'active' : '' }}">
                    <span class="menu-icon">
                        <i class="fa-solid fa-arrow-rotate-left"></i>
                    </span>
                    <span class="menu-label">Pengembalian</span>
                </a>

                {{-- RIWAYAT TRANSAKSI --}}
                <a href="{{ route('portal.mahasiswa.riwayat') }}"
                    class="menu-item {{ request()->routeIs('portal.mahasiswa.riwayat*') ? 'active' : '' }}">
                    <span class="menu-icon">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </span>
                    <span class="menu-label">Riwayat Transaksi</span>
                </a>

            </nav>
            <div class="sidebar-bottom">

                <form action="{{ route('portal.mahasiswa.logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="logout-button">
                        <span class="logout-icon">
                            <i class="fas fa-sign-out-alt"></i>
                        </span>
                        <span>Keluar</span>
                    </button>
                </form>

                <p>© {{ date('Y') }} LabCare</p>

            </div>

        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">

            <!-- TOPBAR -->
            <div class="topbar">
                <div>
                    <h3>Dashboard Mahasiswa</h3>
                    <p>Selamat datang di Portal Mahasiswa LabCare</p>
                </div>

                <div class="profile">
                    <div class="profile-avatar">
                        {{ strtoupper(substr($mahasiswa->nama, 0, 1)) }}
                    </div>

                    <div class="profile-info">
                        <h4>{{ $mahasiswa->nama }}</h4>
                        <p>Mahasiswa</p>
                    </div>
                </div>
            </div>

            <!-- WELCOME BANNER -->
            <section class="welcome-banner">

                <div class="welcome-text">
                    <span class="welcome-label">PORTAL MAHASISWA</span>

                    <h1>Halo, {{ $mahasiswa->nama }}! 👋</h1>

                    <p>
                        Selamat datang di LabCare. Kelola peminjaman dan
                        pengembalian alat laboratorium dengan lebih mudah.
                    </p>

                    <div class="student-info">
                        <span>✦ NIM: {{ $mahasiswa->nim }}</span>
                        <span>✦ Prodi: {{ $mahasiswa->prodi }}</span>
                        <span>✦ Kelas: {{ $mahasiswa->kelas }}</span>
                    </div>
                </div>

                <div class="welcome-illustration">
                    💻
                </div>

            </section>

            <!-- STATISTICS -->
            <div class="section-heading">
                <div>
                    <h2>Ringkasan Aktivitas</h2>
                    <p>Informasi aktivitas peminjaman kamu</p>
                </div>
            </div>

            <section class="stats-grid">

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon purple">▣</div>
                    </div>
                    <h3>{{ $totalPeminjaman }}</h3>
                    <p>Total Peminjaman</p>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon blue">◷</div>
                    </div>
                    <h3>{{ $peminjamanAktif }}</h3>
                    <p>Peminjaman Aktif</p>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon green">↩</div>
                    </div>
                    <h3>{{ $totalPengembalian }}</h3>
                    <p>Total Pengembalian</p>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon orange">▤</div>
                    </div>
                    <h3>{{ $alatTersedia }}</h3>
                    <p>Stok Alat Tersedia</p>
                </div>

            </section>

            <!-- LOWER CONTENT -->
            <section class="content-grid">

                <!-- INFORMATION -->
                <div class="content-card">
                    <h3>Informasi LabCare</h3>
                    <p class="content-subtitle">
                        Informasi penting untuk mahasiswa
                    </p>

                    <div class="info-item">
                        <div class="info-icon">📋</div>
                        <div>
                            <h4>Prosedur Peminjaman Alat</h4>
                            <p>
                                Pastikan data peminjaman sudah sesuai sebelum
                                mengirimkan permohonan kepada petugas laboratorium.
                            </p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">📸</div>
                        <div>
                            <h4>Dokumentasi Kondisi Alat</h4>
                            <p>
                                Perhatikan kondisi alat sebelum digunakan dan
                                dokumentasikan sesuai ketentuan peminjaman.
                            </p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">⏰</div>
                        <div>
                            <h4>Pengembalian Alat</h4>
                            <p>
                                Kembalikan alat sesuai tanggal yang telah
                                ditentukan dan pastikan kondisinya tetap baik.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- QUICK MENU -->
                <div class="content-card">
                    <h3>Menu Layanan</h3>
                    <p class="content-subtitle">
                        Layanan yang tersedia di Portal Mahasiswa
                    </p>

                    <div class="quick-menu">

                        <div class="quick-item">
                            <span>📦</span>
                            <h4>Ajukan Peminjaman</h4>
                        </div>

                        <a href="{{ route('portal.mahasiswa.pengembalian') }}" class="quick-item">
                            <span>🔄</span>
                            <h4>Pengembalian Alat</h4>
                        </a>
                        <a href="{{ route('portal.mahasiswa.riwayat') }}" class="quick-item">
                            <span>📑</span>
                            <h4>Riwayat Transaksi</h4>
                        </a>

                        <div class="quick-item">
                            <span>💻</span>
                            <h4>Informasi Laboratorium</h4>
                        </div>

                    </div>
                </div>

            </section>

            <!-- BOTTOM BANNER -->
            <div class="bottom-banner">
                <span>💡</span>
                <div>
                    <h4>Gunakan Alat Laboratorium dengan Bijak</h4>
                    <p>
                        Jaga kebersihan, keamanan, dan kondisi peralatan
                        laboratorium selama digunakan.
                    </p>
                </div>
            </div>

            <div class="footer">
                © {{ date('Y') }} LabCare — Sistem Informasi Laboratorium
            </div>

        </main>

    </div>

</body>

</html>
