<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Alat | LabCare</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --primary: #7041d2;
            --primary-dark: #5125a8;
            --primary-light: #f2edff;
            --text-dark: #28213c;
            --text-muted: #918ba1;
            --border: #eeeaf5;
            --surface: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background:
                radial-gradient(circle at 90% 5%, #f0eaff 0, transparent 23%),
                #f8f8fc;
            color: var(--text-dark);
        }

        a {
            text-decoration: none;
        }

        .dashboard {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            background: rgba(255, 255, 255, .96);
            border-right: 1px solid #eeeaf6;
            box-shadow: 5px 0 25px rgba(42, 24, 75, .025);
            padding: 28px 20px;
            position: fixed;
            height: 100vh;
            display: flex;
            flex-direction: column;
            z-index: 10;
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
            background: linear-gradient(135deg, #8052e2, #5425b1);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 800;
            box-shadow: 0 7px 16px rgba(105, 53, 205, .23);
        }

        .brand h2 {
            font-size: 21px;
            color: var(--primary-dark);
            font-weight: 800;
        }

        .brand p {
            font-size: 9px;
            color: #9690a5;
            margin-top: 4px;
            letter-spacing: .5px;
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
            padding: 14px;
            border-radius: 12px;
            color: #777187;
            font-size: 12px;
            font-weight: 600;
            transition: all .25s ease;
        }

        .menu-item:hover {
            background: #f7f3ff;
            color: #6832ce;
            transform: translateX(3px);
        }

        .menu-item.active {
            background: linear-gradient(100deg, #f0eaff, #f8f5ff);
            color: #6832ce;
            box-shadow: inset 3px 0 0 var(--primary);
        }

        .menu-icon {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 17px 12px;
            border-top: 1px solid var(--border);
        }

        .sidebar-bottom p {
            color: #a29caf;
            font-size: 10px;
            line-height: 1.8;
        }

        /* MAIN */
        .main-content {
            margin-left: 250px;
            width: calc(100% - 250px);
            padding: 32px 38px;
        }

        /* TOPBAR */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
            gap: 15px;
        }

        .topbar h3 {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .topbar p {
            color: var(--text-muted);
            font-size: 12px;
            margin-top: 6px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 11px;
            background: white;
            padding: 9px 15px;
            border-radius: 15px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 15px rgba(42, 24, 75, .035);
        }

        .profile-avatar {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #eee6ff, #ded0ff);
            color: #6934cc;
            border: 2px solid white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        .profile h4 {
            font-size: 12px;
            font-weight: 700;
        }

        .profile p {
            font-size: 10px;
            color: #9992a8;
            margin-top: 3px;
        }

        /* BANNER */
        .page-banner {
            position: relative;
            isolation: isolate;
            background: linear-gradient(115deg, #49209d 0%, #7040d0 55%, #9674eb 100%);
            border-radius: 23px;
            min-height: 190px;
            padding: 36px 38px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
            overflow: hidden;
            box-shadow: 0 14px 30px rgba(94, 48, 184, .17);
        }

        .page-banner::before,
        .page-banner::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, .07);
            z-index: -1;
        }

        .page-banner::before {
            width: 230px;
            height: 230px;
            right: 100px;
            top: -130px;
        }

        .page-banner::after {
            width: 180px;
            height: 180px;
            right: -45px;
            bottom: -100px;
        }

        .banner-text {
            max-width: 650px;
            position: relative;
            z-index: 1;
        }

        .banner-label {
            display: inline-block;
            background: rgba(255, 255, 255, .18);
            border: 1px solid rgba(255, 255, 255, .15);
            padding: 8px 13px;
            border-radius: 30px;
            font-size: 9px;
            margin-bottom: 15px;
            letter-spacing: 1px;
            font-weight: 700;
        }

        .banner-text h1 {
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 10px;
            letter-spacing: -.8px;
        }

        .banner-text p {
            color: #eee5ff;
            font-size: 12px;
            line-height: 1.9;
            max-width: 570px;
        }

        .banner-icon {
            font-size: 82px;
            margin-right: 35px;
            opacity: .95;
            filter: drop-shadow(0 9px 12px rgba(0, 0, 0, .13));
        }

        /* SUMMARY */
        .summary-grid {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 18px;
            margin-bottom: 35px;
        }

        .summary-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 22px 24px;
            display: flex;
            align-items: center;
            gap: 17px;
            min-height: 105px;
            box-shadow: 0 5px 20px rgba(42, 24, 75, .035);
            transition: .25s;
        }

        .summary-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(42, 24, 75, .07);
        }

        .summary-icon {
            width: 52px;
            height: 52px;
            flex-shrink: 0;
            background: linear-gradient(135deg, #f1eaff, #e8dcff);
            color: #6934cc;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .summary-card h3 {
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 5px;
            color: #302449;
            letter-spacing: -.5px;
        }

        .summary-card p {
            color: #9993a7;
            font-size: 11px;
            line-height: 1.6;
        }

        /* SECTION */
        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            gap: 12px;
        }

        .section-heading h2 {
            font-size: 19px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .section-heading p {
            color: #a19bad;
            font-size: 12px;
            margin-top: 7px;
        }

        .tool-count {
            background: #f3efff;
            color: #6832ce;
            border: 1px solid #e6dcfa;
            border-radius: 30px;
            padding: 9px 16px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* TOOL GRID */
        .tool-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .tool-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            transition: transform .3s ease, box-shadow .3s ease;
            box-shadow: 0 5px 20px rgba(42, 24, 75, .035);
        }

        .tool-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 16px 35px rgba(65, 39, 110, .10);
            border-color: #d9caf7;
        }

        .tool-image {
            height: 205px;
            position: relative;
            background: linear-gradient(135deg, #f5f1ff, #eee8fc);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .tool-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 12px;
            transition: transform .4s ease;
        }

        .tool-card:hover .tool-image img {
            transform: scale(1.07);
        }

        .no-image {
            text-align: center;
            color: #a69bbd;
            font-size: 11px;
        }

        .no-image span {
            display: block;
            font-size: 46px;
            margin-bottom: 10px;
            opacity: .8;
        }

        .tool-body {
            padding: 21px;
        }

        .tool-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 14px;
        }

        .tool-code {
            font-size: 10px;
            color: #9690a5;
            font-weight: 600;
            letter-spacing: .4px;
        }

        .status {
            background: #e9f8ef;
            color: #218653;
            border: 1px solid #d6f1e0;
            font-size: 9px;
            font-weight: 700;
            padding: 6px 11px;
            border-radius: 20px;
            white-space: nowrap;
        }

        .tool-body h3 {
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 11px;
            color: #302747;
            line-height: 1.5;
            letter-spacing: -.3px;
        }

        .tool-category {
            color: #7045bb;
            background: #f3efff;
            border: 1px solid #e9e0fb;
            display: inline-block;
            padding: 7px 11px;
            border-radius: 8px;
            font-size: 10px;
            margin-bottom: 13px;
        }

        .tool-location {
            font-size: 11px;
            color: #9690a5;
            margin-bottom: 17px;
            margin-top: 2px;
            line-height: 1.7;
        }

        .tool-divider {
            border: none;
            border-top: 1px solid #f0edf5;
            margin-bottom: 17px;
        }

        .tool-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .stock-label {
            color: #a19bad;
            font-size: 10px;
            margin-bottom: 4px;
        }

        .stock-number {
            font-size: 21px;
            color: #6934cc;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .btn-borrow {
            background: linear-gradient(135deg, #42038a, #5f23d7);
            color: white;
            border: none;
            padding: 12px 15px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: 700;
            cursor: not-allowed;
            opacity: .65;
            box-shadow: 0 5px 12px rgba(105, 53, 205, .15);
        }

        /* EMPTY STATE */
        .empty-state {
            grid-column: 1 / -1;
            border: 1px dashed #d8c9f5;
            border-radius: 20px;
            padding: 65px 20px;
            text-align: center;
            background: rgba(255, 255, 255, .85);
        }

        .empty-state span {
            display: inline-flex;
            width: 75px;
            height: 75px;
            align-items: center;
            justify-content: center;
            background: #f2edff;
            border-radius: 22px;
            font-size: 38px;
        }

        .empty-state h3 {
            font-size: 16px;
            margin: 15px 0 8px;
        }

        .empty-state p {
            font-size: 12px;
            color: #9690a5;
        }

        /* PAGINATION */
        .pagination-modern {
            margin-top: 38px;
            padding: 22px;
            background: white;
            border: 1px solid #eeeaf6;
            border-radius: 17px;
            box-shadow: 0 5px 18px rgba(42, 24, 75, .025);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
        }

        .pagination-info {
            font-size: 12px;
            color: #9892a7;
        }

        .pagination-info strong {
            color: #5f35b5;
            font-weight: 700;
        }

        .pagination-buttons {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .page-number,
        .page-btn {
            height: 39px;
            min-width: 39px;
            padding: 0 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #eeeaf6;
            border-radius: 10px;
            background: white;
            color: #665b7d;
            font-size: 12px;
            font-weight: 600;
            transition: all .2s ease;
        }

        .page-number:hover,
        .page-btn:not(.disabled):hover {
            background: #f2edff;
            color: #6938c5;
            border-color: #d9cbfa;
            transform: translateY(-2px);
        }

        .page-number.active {
            background: linear-gradient(135deg, #8052df, #6032bd);
            color: white;
            border-color: transparent;
            box-shadow: 0 4px 12px rgba(105, 56, 197, .22);
        }

        .page-btn.disabled {
            background: #f8f7fb;
            color: #c2bdcc;
            cursor: not-allowed;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            padding: 22px 0 8px;
            border-top: 1px solid #eeeaf5;
            color: #aaa4b5;
            font-size: 10px;
            margin-top: 35px;
            letter-spacing: .2px;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .main-content {
                padding: 28px 25px;
            }

            .tool-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 17px;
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

            .page-banner {
                padding: 28px 24px;
            }

            .banner-icon {
                margin-right: 5px;
            }

            .banner-text h1 {
                font-size: 23px;
            }
        }

        @media (max-width: 550px) {
            .main-content {
                padding: 20px 14px;
            }

            .topbar {
                gap: 10px;
            }

            .topbar h3 {
                font-size: 16px;
            }

            .topbar p {
                font-size: 10px;
                max-width: 200px;
                line-height: 1.6;
            }

            .profile {
                padding: 7px;
            }

            .profile-info {
                display: none;
            }

            .profile-avatar {
                width: 34px;
                height: 34px;
            }

            .page-banner {
                border-radius: 18px;
                min-height: auto;
                padding: 25px 21px;
            }

            .banner-text h1 {
                font-size: 21px;
            }

            .banner-text p {
                font-size: 11px;
            }

            .banner-icon {
                display: none;
            }

            .summary-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .summary-card {
                min-height: 90px;
                padding: 18px;
            }

            .tool-grid {
                grid-template-columns: 1fr;
            }

            .section-heading {
                align-items: flex-start;
                gap: 10px;
            }

            .section-heading h2 {
                font-size: 16px;
            }

            .section-heading p {
                font-size: 10px;
                line-height: 1.6;
            }

            .tool-card {
                border-radius: 17px;
            }

            .tool-image {
                height: 220px;
            }

            .pagination-modern {
                padding: 16px 10px;
            }

            .pagination-buttons {
                gap: 5px;
            }

            .page-number,
            .page-btn {
                min-width: 34px;
                height: 35px;
                padding: 0 9px;
                font-size: 10px;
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

                <a href="{{ route('portal.mahasiswa.dashboard') }}" class="menu-item">
                    <span class="menu-icon">
                        <i class="fa-solid fa-house"></i>
                    </span>
                    <span class="menu-label">Beranda</span>
                </a>

                <a href="{{ route('portal.mahasiswa.peminjaman') }}" class="menu-item active">
                    <span class="menu-icon">
                        <i class="fa-solid fa-box"></i>
                    </span>
                    <span class="menu-label">Peminjaman Alat</span>
                </a>

                <a href="{{ route('portal.mahasiswa.pengembalian') }}" class="menu-item">
                    <span class="menu-icon">
                        <i class="fa-solid fa-arrow-rotate-left"></i>
                    </span>
                    <span class="menu-label">Pengembalian</span>
                </a>

                <a href="{{ route('portal.mahasiswa.riwayat') }}" class="menu-item">
                    <span class="menu-icon">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </span>
                    <span class="menu-label">Riwayat Transaksi</span>
                </a>

            </nav>

            <div class="sidebar-bottom">
                <p>
                    LabCare<br>
                    Sistem Informasi Peminjaman dan Pengelolaan Alat Laboratorium
                </p>
            </div>

        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">

            <!-- TOPBAR -->
            <div class="topbar">

                <div>
                    <h3>Peminjaman Alat</h3>
                    <p>Temukan dan pilih alat laboratorium yang kamu butuhkan</p>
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

            <!-- BANNER -->
            <section class="page-banner">

                <div class="banner-text">

                    <span class="banner-label">
                        <i class="fa-solid fa-graduation-cap"></i>
                        LAYANAN MAHASISWA
                    </span>

                    <h1>Peminjaman Alat Laboratorium</h1>

                    <p>
                        Pilih peralatan laboratorium yang kamu perlukan untuk
                        kegiatan praktikum. Pastikan alat dan jumlah yang dipilih
                        sesuai dengan kebutuhan.
                    </p>

                </div>

                <div class="banner-icon">
                    <i class="fa-solid fa-computer"></i>
                </div>

            </section>

            <!-- SUMMARY -->
            <section class="summary-grid">

                <div class="summary-card">

                    <div class="summary-icon">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </div>

                    <div>
                        <h3>{{ $alat->total() }}</h3>
                        <p>Jenis alat yang tersedia</p>
                    </div>

                </div>

                <div class="summary-card">

                    <div class="summary-icon">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>

                    <div>
                        <h3 style="font-size:15px;">
                            {{ $mahasiswa->nama }}
                        </h3>

                        <p>
                            {{ $mahasiswa->nim }} · {{ $mahasiswa->kelas }}
                        </p>
                    </div>

                </div>

            </section>

            <!-- TOOL LIST -->
            <div class="section-heading">

                <div>
                    <h2>Daftar Alat Laboratorium</h2>
                    <p>Pilih alat yang tersedia untuk kebutuhan praktikum kamu.</p>
                </div>

                <span class="tool-count">
                    <i class="fa-solid fa-cube"></i>
                    {{ $alat->total() }} Alat
                </span>

            </div>

            <section class="tool-grid">

                @forelse ($alat as $item)
                    <article class="tool-card">

                        <div class="tool-image">

                            @if ($item->foto)
                                <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_alat }}">
                            @else
                                <div class="no-image">
                                    <span>
                                        <i class="fa-solid fa-computer"></i>
                                    </span>
                                    Foto alat belum tersedia
                                </div>
                            @endif

                        </div>

                        <div class="tool-body">

                            <div class="tool-top">

                                <span class="tool-code">
                                    <i class="fa-solid fa-barcode"></i>
                                    {{ $item->kode_alat }}
                                </span>

                                <span class="status">
                                    <i class="fa-solid fa-circle"></i>
                                    Tersedia
                                </span>

                            </div>

                            <h3>{{ $item->nama_alat }}</h3>

                            <span class="tool-category">
                                <i class="fa-solid fa-tag"></i>
                                {{ $item->category->nama_kategori ?? 'Tanpa kategori' }}
                            </span>

                            <p class="tool-location">
                                <i class="fa-solid fa-location-dot"></i>
                                {{ $item->ruang->nama_ruang ?? 'Belum ditentukan' }}
                            </p>

                            <hr class="tool-divider">

                            <div class="tool-footer">

                                <div>
                                    <p class="stock-label">Stok tersedia</p>
                                    <p class="stock-number">
                                        {{ $item->stok }} <small>unit</small>
                                    </p>
                                </div>

                                <a href="{{ route('portal.mahasiswa.peminjaman.create', $item->id) }}"
                                    class="btn-borrow">
                                    <i class="fa-solid fa-plus"></i>
                                    Ajukan Peminjaman
                                </a>

                            </div>

                        </div>

                    </article>

                @empty

                    <div class="empty-state">

                        <span>
                            <i class="fa-solid fa-box-open"></i>
                        </span>

                        <h3>Belum Ada Alat Tersedia</h3>

                        <p>
                            Saat ini belum ada alat laboratorium yang bisa dipinjam.
                            Silakan periksa kembali nanti.
                        </p>

                    </div>
                @endforelse

            </section>

            <!-- PAGINATION -->
            @if ($alat->hasPages())

                <div class="pagination-modern">

                    <div class="pagination-info">
                        Menampilkan
                        <strong>{{ $alat->firstItem() }}–{{ $alat->lastItem() }}</strong>
                        dari <strong>{{ $alat->total() }}</strong> alat
                    </div>

                    <div class="pagination-buttons">

                        @if ($alat->onFirstPage())
                            <span class="page-btn disabled">
                                <i class="fa-solid fa-chevron-left"></i>
                                &nbsp; Sebelumnya
                            </span>
                        @else
                            <a href="{{ $alat->previousPageUrl() }}" class="page-btn">
                                <i class="fa-solid fa-chevron-left"></i>
                                &nbsp; Sebelumnya
                            </a>
                        @endif

                        @for ($page = 1; $page <= $alat->lastPage(); $page++)
                            @if ($page == $alat->currentPage())
                                <span class="page-number active">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $alat->url($page) }}" class="page-number">
                                    {{ $page }}
                                </a>
                            @endif
                        @endfor

                        @if ($alat->hasMorePages())
                            <a href="{{ $alat->nextPageUrl() }}" class="page-btn">
                                Berikutnya &nbsp;
                                <i class="fa-solid fa-chevron-right"></i>
                            </a>
                        @else
                            <span class="page-btn disabled">
                                Berikutnya &nbsp;
                                <i class="fa-solid fa-chevron-right"></i>
                            </span>
                        @endif

                    </div>

                </div>

            @endif

            <!-- FOOTER -->
            <div class="footer">
                © {{ date('Y') }} LabCare — Sistem Informasi Laboratorium
            </div>

        </main>

    </div>

</body>

</html>
