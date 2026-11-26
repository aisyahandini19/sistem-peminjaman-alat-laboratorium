<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembalian Alat | LabCare</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f7f7fc;
            color: #29243b;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #fff;
            padding: 28px 18px;
            border-right: 1px solid #eeeaf6;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px;
            margin-bottom: 38px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            background: linear-gradient(135deg, #5125a8, #8655e9);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .brand h2 {
            font-size: 21px;
            font-weight: 800;
            color: #5125a8;
        }

        .brand small {
            color: #918ba1;
            font-size: 10px;
        }

        .menu-title {
            font-size: 10px;
            color: #aaa3b8;
            font-weight: 700;
            letter-spacing: 1.2px;
            padding: 0 12px;
            margin-bottom: 12px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            border-radius: 11px;
            text-decoration: none;
            color: #777187;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .menu-item:hover {
            background: #f5f0ff;
            color: #6d35d5;
        }

        .menu-item.active {
            background: #f0eaff;
            color: #6d35d5;
        }

        .menu-icon {
            width: 20px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .logout-button {
            width: 100%;
            border: 0;
            background: transparent;
            cursor: pointer;
            text-align: left;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px 38px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .topbar h3 {
            font-size: 19px;
            font-weight: 700;
        }

        .topbar p {
            font-size: 12px;
            color: #918ba1;
            margin-top: 5px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 11px;
            background: white;
            border: 1px solid #eeeaf6;
            padding: 9px 14px;
            border-radius: 13px;
        }

        .profile-icon {
            width: 37px;
            height: 37px;
            border-radius: 50%;
            background: #f0eaff;
            color: #6d35d5;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile strong {
            display: block;
            font-size: 12px;
        }

        .profile small {
            color: #918ba1;
            font-size: 10px;
        }

        .page-banner {
            background: linear-gradient(120deg, #5125a8, #8050dc);
            color: white;
            padding: 28px 30px;
            border-radius: 18px;
            margin-bottom: 25px;
            position: relative;
            overflow: hidden;
        }

        .page-banner h1 {
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .page-banner p {
            font-size: 13px;
            color: #eee5ff;
            line-height: 1.7;
            max-width: 600px;
        }

        .banner-icon {
            position: absolute;
            right: 45px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 75px;
            opacity: .15;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
        }

        .section-heading h3 {
            font-size: 16px;
            font-weight: 700;
        }

        .section-heading p {
            font-size: 12px;
            color: #918ba1;
            margin-top: 5px;
        }

        .loan-card {
            background: white;
            border: 1px solid #eeeaf6;
            border-radius: 16px;
            padding: 22px;
            margin-bottom: 17px;
            transition: .2s;
        }

        .loan-card:hover {
            border-color: #d9c8fa;
            box-shadow: 0 8px 24px rgba(70, 40, 120, .06);
        }

        .loan-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .loan-code {
            color: #6d35d5;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .loan-header h4 {
            font-size: 15px;
            font-weight: 700;
        }

        .loan-date {
            color: #918ba1;
            font-size: 11px;
            margin-top: 7px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 30px;
            padding: 8px 12px;
            font-size: 10px;
            font-weight: 700;
        }

        .status-waiting {
            color: #946200;
            background: #fff4d7;
        }

        .status-accepted {
            color: #16804a;
            background: #e4f8ed;
        }

        .status-rejected {
            color: #c33b4b;
            background: #ffebee;
        }

        .status-none {
            color: #6d35d5;
            background: #f0eaff;
        }

        .equipment-list {
            background: #faf9fd;
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 17px;
        }

        .equipment-title {
            color: #918ba1;
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: .6px;
        }

        .equipment-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 8px 0;
            border-bottom: 1px solid #eeeaf6;
            font-size: 12px;
        }

        .equipment-row:last-child {
            border-bottom: 0;
        }

        .equipment-row span:last-child {
            color: #6d35d5;
            font-weight: 700;
            white-space: nowrap;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: #6d35d5;
            color: white;
            text-decoration: none;
            padding: 11px 17px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            border: none;
            transition: .2s;
        }

        .btn-primary:hover {
            background: #5125a8;
            color: white;
            transform: translateY(-1px);
        }

        .btn-disabled {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #f0eff3;
            color: #918ba1;
            padding: 11px 17px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
        }

        .empty-state {
            background: white;
            border: 1px solid #eeeaf6;
            border-radius: 16px;
            text-align: center;
            padding: 55px 20px;
        }

        .empty-icon {
            width: 65px;
            height: 65px;
            background: #f0eaff;
            color: #6d35d5;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin: 0 auto 17px;
        }

        .empty-state h4 {
            font-size: 16px;
            margin-bottom: 8px;
        }

        .empty-state p {
            font-size: 12px;
            color: #918ba1;
            line-height: 1.7;
        }

        .alert {
            padding: 14px 17px;
            border-radius: 11px;
            margin-bottom: 18px;
            font-size: 12px;
        }

        .alert-success {
            color: #176b42;
            background: #e5f8ed;
        }

        .alert-danger {
            color: #a82f3e;
            background: #ffebee;
        }

        .pagination {
            margin-top: 22px;
        }

        .pagination nav {
            display: flex;
            justify-content: center;
        }

        .pagination nav div:first-child {
            display: none;
        }

        .pagination nav span,
        .pagination nav a {
            display: inline-block;
            padding: 8px 12px;
            margin: 2px;
            border-radius: 8px;
            font-size: 11px;
            text-decoration: none;
        }

        .pagination nav span[aria-current="page"] span {
            background: #6d35d5;
            color: white;
        }

        .pagination nav a {
            background: white;
            color: #6d35d5;
            border: 1px solid #eeeaf6;
        }

        @media(max-width: 900px) {
            .sidebar {
                width: 210px;
            }

            .main-content {
                margin-left: 210px;
                padding: 25px;
            }
        }

        @media(max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 18px;
            }

            .brand {
                margin-bottom: 20px;
            }

            .menu {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
            }

            .sidebar-bottom {
                margin-top: 15px;
            }

            .main-content {
                margin-left: 0;
                padding: 20px 15px;
            }

            .topbar {
                align-items: flex-start;
                gap: 12px;
                flex-direction: column;
            }

            .banner-icon {
                right: 20px;
                font-size: 55px;
            }

            .page-banner {
                padding: 24px 20px;
            }

            .page-banner h1 {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">
                <i class="fas fa-laptop"></i>
            </div>
            <div>
                <h2>LabCare</h2>
                <small>LABORATORY MANAGEMENT</small>
            </div>
        </div>

        <div class="menu-title">MENU UTAMA</div>

        <nav class="menu">

            <a href="{{ route('portal.mahasiswa.dashboard') }}" class="menu-item">
                <span class="menu-icon">
                    <i class="fas fa-home"></i>
                </span>
                <span class="menu-label">Beranda</span>
            </a>

            <a href="{{ route('portal.mahasiswa.peminjaman') }}" class="menu-item">
                <span class="menu-icon">
                    <i class="fas fa-box"></i>
                </span>
                <span class="menu-label">Peminjaman Alat</span>
            </a>

            <a href="{{ route('portal.mahasiswa.pengembalian') }}" class="menu-item active">
                <span class="menu-icon">
                    <i class="fas fa-undo"></i>
                </span>
                <span class="menu-label">Pengembalian</span>
            </a>

            <a href="{{ route('portal.mahasiswa.riwayat') }}" class="menu-item">
                <span class="menu-icon">
                    <i class="fas fa-history"></i>
                </span>
                <span class="menu-label">Riwayat Transaksi</span>
            </a>

        </nav>

    </aside>
    <main class="main-content">

        <div class="topbar">
            <div>
                <h3>Pengembalian Alat</h3>
                <p>Portal Mahasiswa / Pengembalian</p>
            </div>

            <div class="profile">
                <div class="profile-icon">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <strong>{{ $mahasiswa->nama }}</strong>
                    <small>{{ $mahasiswa->nim }}</small>
                </div>
            </div>
        </div>

        <section class="page-banner">
            <div>
                <h1>Pengembalian Alat Laboratorium</h1>
                <p>
                    Kelola pengembalian alat yang telah kamu pinjam.
                    Pilih transaksi peminjaman untuk mengajukan pengembalian
                    dan melaporkan kondisi alat kepada petugas laboratorium.
                </p>
            </div>
            <i class="fas fa-box-open banner-icon"></i>
        </section>

        @if (session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        <div class="section-heading">
            <div>
                <h3>Daftar Peminjaman</h3>
                <p>Pilih transaksi yang ingin kamu kembalikan.</p>
            </div>
        </div>

        @forelse($peminjaman as $item)

            <div class="loan-card">

                <div class="loan-header">
                    <div>
                        <div class="loan-code">
                            KODE PEMINJAMAN #{{ $item->id }}
                        </div>

                        <h4>Detail Peminjaman Alat</h4>

                        <div class="loan-date">
                            <i class="far fa-calendar-alt"></i>
                            Tanggal pinjam:
                            {{ $item->tanggal_pinjam ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') : '-' }}
                        </div>
                    </div>

                    <div>
                        @if ($item->pengembalian)
                            @if ($item->pengembalian->status === 'menunggu')
                                <span class="status status-waiting">
                                    <i class="fas fa-clock"></i>
                                    Menunggu pemeriksaan
                                </span>
                            @elseif($item->pengembalian->status === 'diterima')
                                <span class="status status-accepted">
                                    <i class="fas fa-check-circle"></i>
                                    Pengembalian diterima
                                </span>
                            @else
                                <span class="status status-rejected">
                                    <i class="fas fa-times-circle"></i>
                                    Pengajuan ditolak
                                </span>
                            @endif
                        @else
                            <span class="status status-none">
                                <i class="fas fa-info-circle"></i>
                                Belum diajukan
                            </span>
                        @endif
                    </div>
                </div>

                <div class="equipment-list">
                    <div class="equipment-title">Alat yang dipinjam</div>

                    @foreach ($item->detailPeminjaman as $detail)
                        <div class="equipment-row">
                            <span>
                                <i class="fas fa-box text-muted"></i>
                                {{ $detail->alat->nama_alat ?? 'Alat tidak ditemukan' }}
                            </span>

                            <span>{{ $detail->jumlah }} unit</span>
                        </div>
                    @endforeach
                </div>

                @if (!$item->pengembalian)
                    <a href="{{ route('portal.mahasiswa.pengembalian.create', $item->id) }}" class="btn-primary">
                        <i class="fas fa-undo"></i>
                        Ajukan Pengembalian
                    </a>
                @else
                    <span class="btn-disabled">
                        <i class="fas fa-check"></i>
                        Pengajuan sudah dikirim
                    </span>
                @endif

            </div>

        @empty

            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-box-open"></i>
                </div>

                <h4>Belum Ada Peminjaman</h4>

                <p>
                    Belum ada transaksi peminjaman yang dapat diajukan
                    pengembaliannya. Silakan periksa kembali menu peminjaman alat.
                </p>
            </div>

        @endforelse

        <div class="pagination">
            {{ $peminjaman->links() }}
        </div>

    </main>

</body>

</html>
