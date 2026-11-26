<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengembalian | LabCare</title>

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
            background: white;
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
            padding: 26px 30px;
            border-radius: 18px;
            margin-bottom: 24px;
        }

        .page-banner h1 {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .page-banner p {
            color: #eee5ff;
            font-size: 12px;
            line-height: 1.7;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #6d35d5;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .form-card {
            background: white;
            border: 1px solid #eeeaf6;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 20px;
        }

        .card-heading {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 20px;
        }

        .card-heading-icon {
            width: 38px;
            height: 38px;
            background: #f0eaff;
            color: #6d35d5;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-heading h3 {
            font-size: 15px;
            font-weight: 700;
        }

        .card-heading p {
            color: #918ba1;
            font-size: 10px;
            margin-top: 4px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .info-item {
            background: #faf9fd;
            border-radius: 11px;
            padding: 14px;
        }

        .info-item small {
            display: block;
            font-size: 10px;
            color: #918ba1;
            margin-bottom: 7px;
        }

        .info-item strong {
            font-size: 12px;
            font-weight: 700;
        }

        .equipment-card {
            border: 1px solid #eeeaf6;
            border-radius: 13px;
            padding: 18px;
            margin-bottom: 15px;
        }

        .equipment-card h4 {
            font-size: 14px;
            margin-bottom: 7px;
        }

        .equipment-card .quantity {
            color: #918ba1;
            font-size: 11px;
            margin-bottom: 18px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #e8e3f0;
            border-radius: 9px;
            background: white;
            color: #29243b;
            font-family: inherit;
            font-size: 12px;
            outline: none;
            transition: .2s;
        }

        .form-control:focus {
            border-color: #8b62df;
            box-shadow: 0 0 0 3px #f0eaff;
        }

        textarea.form-control {
            resize: vertical;
        }

        .form-hint {
            display: block;
            color: #918ba1;
            font-size: 10px;
            margin-top: 7px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 8px;
        }

        .btn-primary,
        .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 19px;
            border-radius: 10px;
            text-decoration: none;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            border: 0;
        }

        .btn-primary {
            background: #6d35d5;
            color: white;
        }

        .btn-primary:hover {
            background: #5125a8;
        }

        .btn-secondary {
            background: #f2f0f6;
            color: #6e687d;
        }

        .alert-danger {
            background: #ffebee;
            color: #a82f3e;
            border-radius: 11px;
            padding: 15px 18px;
            margin-bottom: 18px;
            font-size: 12px;
        }

        .alert-danger ul {
            padding-left: 20px;
            margin-top: 8px;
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
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .form-card {
                padding: 18px;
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
                <span class="menu-icon">⌂</span>
                <span>Beranda</span>
            </a>

            <a href="{{ route('portal.mahasiswa.peminjaman') }}" class="menu-item">
                <span class="menu-icon">▣</span>
                <span>Peminjaman Alat</span>
            </a>

            <a href="{{ route('portal.mahasiswa.pengembalian') }}" class="menu-item active">
                <span class="menu-icon"><i class="fas fa-undo"></i></span>
                <span>Pengembalian</span>
            </a>

            <a href="#" class="menu-item">
                <span class="menu-icon">▤</span>
                <span>Riwayat Transaksi</span>
            </a>

        </nav>

        <div class="sidebar-bottom">
            <form action="{{ route('portal.mahasiswa.logout') }}" method="POST">
                @csrf
                <button type="submit" class="menu-item logout-button">
                    <span class="menu-icon"><i class="fas fa-sign-out-alt"></i></span>
                    <span>Keluar</span>
                </button>
            </form>
        </div>

    </aside>

    <main class="main-content">

        <div class="topbar">
            <div>
                <h3>Formulir Pengembalian</h3>
                <p>Portal Mahasiswa / Pengembalian / Formulir</p>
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

        <a href="{{ route('portal.mahasiswa.pengembalian') }}" class="back-link">
            <i class="fas fa-arrow-left"></i>
            Kembali ke daftar pengembalian
        </a>

        <section class="page-banner">
            <h1>Formulir Pengembalian Alat</h1>
            <p>
                Lengkapi informasi pengembalian dan laporkan kondisi
                setiap alat yang kamu pinjam dengan benar.
            </p>
        </section>

        @if ($errors->any())
            <div class="alert-danger">
                <strong><i class="fas fa-exclamation-circle"></i> Periksa kembali data kamu.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('portal.mahasiswa.pengembalian.store', $peminjaman->id) }}" method="POST"
            enctype="multipart/form-data">

            @csrf

            <div class="form-card">

                <div class="card-heading">
                    <div class="card-heading-icon">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <div>
                        <h3>Informasi Peminjaman</h3>
                        <p>Periksa kembali data transaksi peminjaman kamu.</p>
                    </div>
                </div>

                <div class="info-grid">

                    <div class="info-item">
                        <small>Nama Mahasiswa</small>
                        <strong>{{ $mahasiswa->nama }}</strong>
                    </div>

                    <div class="info-item">
                        <small>NIM</small>
                        <strong>{{ $mahasiswa->nim }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Kode Peminjaman</small>
                        <strong>#{{ $peminjaman->id }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Tanggal Rencana Kembali</small>
                        <strong>
                            {{ $peminjaman->tanggal_rencana_kembali
                                ? \Carbon\Carbon::parse($peminjaman->tanggal_rencana_kembali)->format('d M Y')
                                : '-' }}
                        </strong>
                    </div>

                </div>

            </div>

            <div class="form-card">

                <div class="card-heading">
                    <div class="card-heading-icon">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <div>
                        <h3>Detail Kondisi Alat</h3>
                        <p>Isi informasi untuk setiap alat yang dikembalikan.</p>
                    </div>
                </div>

                @foreach ($peminjaman->detailPeminjaman as $detail)
                    <div class="equipment-card">

                        <h4>{{ $detail->alat->nama_alat ?? 'Alat tidak ditemukan' }}</h4>

                        <p class="quantity">
                            <i class="fas fa-box"></i>
                            Jumlah dipinjam: {{ $detail->jumlah }} unit
                        </p>

                        <div class="form-group">
                            <label>Jumlah yang dikembalikan</label>

                            <input type="number" name="details[{{ $detail->id }}][jumlah_dikembalikan]"
                                class="form-control" min="1" max="{{ $detail->jumlah }}"
                                value="{{ old('details.' . $detail->id . '.jumlah_dikembalikan', $detail->jumlah) }}"
                                required>
                        </div>

                        <div class="form-group">
                            <label>Kondisi alat</label>

                            <select name="details[{{ $detail->id }}][kondisi]" class="form-control" required>

                                <option value="baik"
                                    {{ old('details.' . $detail->id . '.kondisi', 'baik') === 'baik' ? 'selected' : '' }}>
                                    Baik
                                </option>

                                <option value="rusak"
                                    {{ old('details.' . $detail->id . '.kondisi') === 'rusak' ? 'selected' : '' }}>
                                    Rusak
                                </option>

                                <option value="hilang"
                                    {{ old('details.' . $detail->id . '.kondisi') === 'hilang' ? 'selected' : '' }}>
                                    Hilang
                                </option>

                            </select>
                        </div>

                        <div class="form-group">
                            <label>Foto kondisi alat</label>

                            <input type="file" name="details[{{ $detail->id }}][foto_kondisi]"
                                class="form-control" accept="image/*">

                            <small class="form-hint">
                                Unggah foto kondisi alat jika diperlukan. Maksimal 2 MB.
                            </small>
                        </div>

                        <div class="form-group">
                            <label>Catatan kondisi alat</label>

                            <textarea name="details[{{ $detail->id }}][catatan]" class="form-control" rows="3"
                                placeholder="Tuliskan catatan kondisi alat jika ada...">{{ old('details.' . $detail->id . '.catatan') }}</textarea>
                        </div>

                    </div>
                @endforeach

            </div>

            <div class="form-card">

                <div class="card-heading">
                    <div class="card-heading-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div>
                        <h3>Informasi Pengembalian</h3>
                        <p>Lengkapi tanggal dan catatan pengembalian.</p>
                    </div>
                </div>

                <div class="form-group">
                    <label>Tanggal Pengembalian</label>

                    <input type="date" name="tanggal_pengembalian" class="form-control"
                        value="{{ old('tanggal_pengembalian', date('Y-m-d')) }}" required>
                </div>

                <div class="form-group">
                    <label>Catatan untuk Petugas</label>

                    <textarea name="catatan" class="form-control" rows="4"
                        placeholder="Tambahkan informasi lain untuk petugas jika diperlukan...">{{ old('catatan') }}</textarea>
                </div>

                <div class="form-actions">

                    <button type="submit" class="btn-primary">
                        <i class="fas fa-paper-plane"></i>
                        Kirim Pengajuan
                    </button>

                    <a href="{{ route('portal.mahasiswa.pengembalian') }}" class="btn-secondary">
                        <i class="fas fa-times"></i>
                        Batal
                    </a>

                </div>

            </div>

        </form>

    </main>

</body>

</html>
