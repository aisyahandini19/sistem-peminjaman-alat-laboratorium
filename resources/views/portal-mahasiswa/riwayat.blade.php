<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi | LabCare</title>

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
            background: #fff;
            padding: 28px 20px;
            border-right: 1px solid #eeeaf6;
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
            transition: .2s;
        }

        .menu-item:hover,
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

        .sidebar-bottom form {
            margin-bottom: 12px;
        }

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
            text-align: left;
            transition: .2s;
        }

        .logout-button:hover {
            background: #ffe8eb;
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
            gap: 15px;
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

        /* PAGE BANNER */
        .page-banner {
            background: linear-gradient(115deg, #5122a8, #7440d5, #9670ed);
            border-radius: 18px;
            padding: 27px 30px;
            color: white;
            margin-bottom: 24px;
        }

        .page-banner span {
            display: inline-block;
            background: rgba(255, 255, 255, .16);
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 10px;
            margin-bottom: 13px;
        }

        .page-banner h1 {
            font-size: 23px;
            margin-bottom: 8px;
        }

        .page-banner p {
            color: #eee5ff;
            font-size: 12px;
            line-height: 1.7;
        }

        /* CONTENT CARD */
        .history-card {
            background: white;
            border: 1px solid #eeeaf6;
            border-radius: 16px;
            padding: 23px;
            box-shadow: 0 4px 15px rgba(49, 27, 89, .025);
        }

        .history-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .history-heading h2 {
            font-size: 16px;
            font-weight: 800;
        }

        .history-heading p {
            color: #9993a7;
            font-size: 11px;
            margin-top: 5px;
        }

        .total-badge {
            background: #f0eaff;
            color: #6832ce;
            border-radius: 20px;
            padding: 8px 12px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* TRANSACTION ITEM */
        .transaction-item {
            border: 1px solid #eeeaf6;
            border-radius: 14px;
            padding: 19px;
            margin-bottom: 15px;
            transition: .2s;
        }

        .transaction-item:last-child {
            margin-bottom: 0;
        }

        .transaction-item:hover {
            border-color: #d9cafa;
            box-shadow: 0 5px 16px rgba(75, 40, 140, .05);
        }

        .transaction-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 16px;
        }

        .transaction-number {
            color: #8c849d;
            font-size: 10px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .transaction-top h3 {
            font-size: 14px;
            font-weight: 800;
        }

        .status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-menunggu {
            background: #fff4dc;
            color: #b77916;
        }

        .status-disetujui {
            background: #e8f2ff;
            color: #3475c5;
        }

        .status-dipinjam {
            background: #f0eaff;
            color: #6832ce;
        }

        .status-ditolak {
            background: #ffe9ec;
            color: #d34c61;
        }

        .status-selesai {
            background: #e5f8ed;
            color: #26945a;
        }

        .status-lain {
            background: #f1eff5;
            color: #777187;
        }

        .transaction-details {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 13px;
            padding: 15px 0;
            border-top: 1px solid #f1eef6;
            border-bottom: 1px solid #f1eef6;
        }

        .detail-label {
            color: #a19bad;
            font-size: 10px;
            margin-bottom: 6px;
        }

        .detail-value {
            color: #393149;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.6;
        }

        .equipment-list {
            margin-top: 14px;
        }

        .equipment-title {
            font-size: 11px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .equipment-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 8px 0;
            border-bottom: 1px dashed #eeeaf6;
            font-size: 11px;
            color: #716a80;
        }

        .equipment-row:last-child {
            border-bottom: none;
        }

        .equipment-row strong {
            color: #393149;
        }

        .return-info {
            margin-top: 13px;
            padding: 12px 14px;
            background: #f8f5ff;
            border-radius: 10px;
            font-size: 11px;
            color: #66528b;
            line-height: 1.7;
        }

        /* EMPTY */
        .empty-state {
            text-align: center;
            padding: 55px 20px;
        }

        .empty-icon {
            width: 65px;
            height: 65px;
            background: #f0eaff;
            color: #7041d2;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            margin: 0 auto 17px;
        }

        .empty-state h3 {
            font-size: 15px;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: #9993a7;
            font-size: 11px;
            line-height: 1.7;
            margin-bottom: 18px;
        }

        .empty-button {
            display: inline-block;
            padding: 11px 17px;
            background: #7041d2;
            color: white;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 700;
        }

        /* PAGINATION */
        .pagination {
            margin-top: 22px;
        }

        .pagination nav>div:first-child {
            display: none;
        }

        .pagination nav>div:last-child {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pagination nav span,
        .pagination nav a {
            font-size: 11px !important;
        }

        .footer {
            text-align: center;
            color: #aaa4b5;
            font-size: 10px;
            margin-top: 28px;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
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
        }

        @media (max-width: 600px) {
            .main-content {
                padding: 20px 13px;
            }

            .topbar {
                align-items: flex-start;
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

            .page-banner {
                padding: 22px 19px;
            }

            .page-banner h1 {
                font-size: 19px;
            }

            .history-card {
                padding: 15px;
            }

            .transaction-details {
                grid-template-columns: repeat(2, 1fr);
            }

            .transaction-top {
                flex-direction: column;
            }

            .history-heading {
                align-items: flex-start;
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
                <a href="{{ route('portal.mahasiswa.dashboard') }}" class="menu-item">
                    <span class="menu-icon">
                        <i class="fa-solid fa-house"></i>
                    </span>
                    <span class="menu-label">Beranda</span>
                </a>

                {{-- PEMINJAMAN ALAT --}}
                <a href="{{ route('portal.mahasiswa.peminjaman') }}" class="menu-item">
                    <span class="menu-icon">
                        <i class="fa-solid fa-box"></i>
                    </span>
                    <span class="menu-label">Peminjaman Alat</span>
                </a>

                {{-- PENGEMBALIAN --}}
                <a href="{{ route('portal.mahasiswa.pengembalian') }}" class="menu-item">
                    <span class="menu-icon">
                        <i class="fa-solid fa-arrow-rotate-left"></i>
                    </span>
                    <span class="menu-label">Pengembalian</span>
                </a>

                {{-- RIWAYAT TRANSAKSI --}}
                <a href="{{ route('portal.mahasiswa.riwayat') }}" class="menu-item active">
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
                    <h3>Riwayat Transaksi</h3>
                    <p>Daftar aktivitas peminjaman dan pengembalian alat</p>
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
                <span>PORTAL MAHASISWA</span>
                <h1>Riwayat Transaksi 📑</h1>
                <p>
                    Pantau seluruh aktivitas peminjaman dan pengembalian
                    alat laboratorium yang pernah kamu ajukan.
                </p>
            </section>

            <!-- RIWAYAT -->
            <section class="history-card">

                <div class="history-heading">
                    <div>
                        <h2>Daftar Transaksi</h2>
                        <p>Riwayat transaksi berdasarkan akun mahasiswa kamu</p>
                    </div>

                    <span class="total-badge">
                        {{ $riwayat->total() }} Transaksi
                    </span>
                </div>

                @forelse ($riwayat as $transaksi)

                    @php
                        $status = strtolower($transaksi->status ?? '');

                        $statusClass = match ($status) {
                            'menunggu' => 'status-menunggu',
                            'disetujui' => 'status-disetujui',
                            'dipinjam' => 'status-dipinjam',
                            'ditolak' => 'status-ditolak',
                            'selesai' => 'status-selesai',
                            default => 'status-lain',
                        };

                        $statusLabel = $transaksi->status ? ucfirst($transaksi->status) : 'Belum ada status';
                    @endphp

                    <article class="transaction-item">

                        <div class="transaction-top">
                            <div>
                                <div class="transaction-number">
                                    TRANSAKSI #PMJ-{{ str_pad($transaksi->id, 5, '0', STR_PAD_LEFT) }}
                                </div>

                                <h3>Transaksi Peminjaman Alat</h3>
                            </div>

                            <span class="status {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>
                        </div>

                        <div class="transaction-details">

                            <div>
                                <div class="detail-label">Tanggal Pengajuan</div>
                                <div class="detail-value">
                                    {{ $transaksi->tanggal_pengajuan ? $transaksi->tanggal_pengajuan->format('d/m/Y') : '-' }}
                                </div>
                            </div>

                            <div>
                                <div class="detail-label">Tanggal Peminjaman</div>
                                <div class="detail-value">
                                    {{ $transaksi->tanggal_pinjam ? $transaksi->tanggal_pinjam->format('d/m/Y') : '-' }}
                                </div>
                            </div>

                            <div>
                                <div class="detail-label">Rencana Kembali</div>
                                <div class="detail-value">
                                    {{ $transaksi->tanggal_rencana_kembali ? $transaksi->tanggal_rencana_kembali->format('d/m/Y') : '-' }}
                                </div>
                            </div>

                        </div>

                        <div class="equipment-list">
                            <div class="equipment-title">Alat yang Dipinjam</div>

                            @forelse ($transaksi->detailPeminjaman as $detail)
                                <div class="equipment-row">
                                    <span>
                                        {{ $detail->alat->nama_alat ?? 'Data alat tidak tersedia' }}
                                    </span>

                                    <strong>
                                        {{ $detail->jumlah }} unit
                                    </strong>
                                </div>

                            @empty

                                <div class="equipment-row">
                                    <span>Belum ada detail alat.</span>
                                </div>
                            @endforelse
                        </div>

                        @if ($transaksi->pengembalian)
                            <div class="return-info">
                                <strong>Informasi Pengembalian</strong><br>

                                Tanggal pengembalian:
                                {{ $transaksi->pengembalian->tanggal_pengembalian
                                    ? $transaksi->pengembalian->tanggal_pengembalian->format('d/m/Y')
                                    : 'Belum tercatat' }}

                                @if ($transaksi->pengembalian->status)
                                    <br>
                                    Status pengembalian:
                                    {{ ucfirst($transaksi->pengembalian->status) }}
                                @endif
                            </div>
                        @else
                            @if ($status !== 'ditolak' && $status !== 'selesai')
                                <div class="return-info">
                                    Informasi pengembalian belum tersedia.
                                </div>
                            @endif
                        @endif

                    </article>

                @empty

                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-receipt"></i>
                        </div>

                        <h3>Belum Ada Riwayat Transaksi</h3>

                        <p>
                            Kamu belum memiliki transaksi peminjaman alat.
                            Transaksi yang diajukan nantinya akan tampil di halaman ini.
                        </p>

                        <a href="{{ route('portal.mahasiswa.peminjaman') }}" class="empty-button">
                            Lihat Daftar Alat
                        </a>
                    </div>

                @endforelse

                <!-- PAGINATION -->
                @if ($riwayat->hasPages())
                    <div class="pagination">
                        {{ $riwayat->links() }}
                    </div>
                @endif

            </section>

            <div class="footer">
                © {{ date('Y') }} LabCare — Sistem Informasi Laboratorium
            </div>

        </main>

    </div>

</body>

</html>
