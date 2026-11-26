<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Peminjaman | LabCare</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #7041d2;
            --primary-dark: #5427ad;
            --primary-light: #f2edff;
            --text-dark: #29213e;
            --text-muted: #938da3;
            --border: #eeeaf5;
            --surface: #ffffff;
            --background: #f7f6fb;
            --success: #159b72;
            --danger: #df526c;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--background);
            color: var(--text-dark);
            min-height: 100vh;
        }

        a {
            text-decoration: none;
        }

        .page-wrapper {
            max-width: 1250px;
            margin: auto;
            padding: 35px 32px 55px;
        }

        /* HEADER */

        .top-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--primary);
            color: white;
            border-radius: 13px;
            font-size: 19px;
            box-shadow: 0 6px 15px rgba(112, 65, 210, .2);
        }

        .brand-name {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .brand-name span {
            color: var(--primary);
        }

        .brand-caption {
            color: var(--text-muted);
            font-size: 11px;
            margin-top: 3px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .student-mini {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            border: 1px solid var(--border);
            padding: 8px 13px;
            border-radius: 13px;
        }

        .mini-avatar {
            width: 34px;
            height: 34px;
            background: var(--primary-light);
            color: var(--primary);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .student-mini strong {
            display: block;
            font-size: 12px;
        }

        .student-mini span {
            display: block;
            font-size: 10px;
            color: var(--text-muted);
            margin-top: 3px;
        }

        /* BREADCRUMB */

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text-muted);
            font-size: 12px;
            margin-bottom: 22px;
        }

        .breadcrumb a {
            color: var(--text-muted);
        }

        .breadcrumb a:hover {
            color: var(--primary);
        }

        .breadcrumb .current {
            color: var(--primary);
            font-weight: 700;
        }

        /* PAGE INTRO */

        .page-intro {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 27px;
            gap: 20px;
        }

        .intro-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--primary);
            background: var(--primary-light);
            padding: 7px 11px;
            border-radius: 8px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .4px;
            margin-bottom: 12px;
        }

        .page-intro h1 {
            font-size: 29px;
            letter-spacing: -1px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .page-intro p {
            color: var(--text-muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 11px 15px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 11px;
            color: #686176;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
            white-space: nowrap;
        }

        .back-button:hover {
            border-color: var(--primary);
            color: var(--primary);
            transform: translateY(-2px);
        }

        /* MAIN LAYOUT */

        .main-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 335px;
            align-items: start;
            gap: 23px;
        }

        .left-column,
        .right-column {
            min-width: 0;
        }

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 17px;
            padding: 23px;
            margin-bottom: 20px;
            box-shadow: 0 5px 22px rgba(48, 32, 78, .025);
        }

        .panel-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 21px;
        }

        .heading-icon {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--primary-light);
            color: var(--primary);
            border-radius: 11px;
            font-size: 15px;
        }

        .panel-heading h2 {
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .panel-heading p {
            color: var(--text-muted);
            font-size: 10px;
        }

        /* STUDENT */

        .student-card {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 16px;
            border-radius: 13px;
            background: linear-gradient(110deg, #f7f3ff, #fbfaff);
            border: 1px solid #eee7ff;
            margin-bottom: 19px;
        }

        .student-avatar {
            width: 53px;
            height: 53px;
            flex-shrink: 0;
            border-radius: 15px;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .student-card h3 {
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .student-card p {
            color: var(--text-muted);
            font-size: 11px;
        }

        .verified {
            margin-left: auto;
            align-self: flex-start;
            color: var(--success);
            font-size: 11px;
        }

        .student-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 17px;
        }

        .detail-item span {
            display: block;
            font-size: 10px;
            color: var(--text-muted);
            margin-bottom: 6px;
        }

        .detail-item strong {
            font-size: 12px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        /* EQUIPMENT */

        .equipment-card {
            display: flex;
            gap: 17px;
            align-items: center;
        }

        .equipment-image {
            width: 118px;
            height: 112px;
            flex-shrink: 0;
            overflow: hidden;
            background: var(--primary-light);
            border-radius: 13px;
        }

        .equipment-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .equipment-info {
            min-width: 0;
        }

        .equipment-code {
            display: inline-block;
            background: #f4f1f9;
            color: #827a91;
            font-size: 10px;
            font-weight: 700;
            padding: 5px 8px;
            border-radius: 6px;
            margin-bottom: 8px;
        }

        .equipment-info h3 {
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 8px;
            overflow-wrap: anywhere;
        }

        .equipment-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .equipment-meta span {
            color: var(--text-muted);
            font-size: 10px;
        }

        .equipment-meta i {
            color: var(--primary);
            margin-right: 5px;
        }

        .stock-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #eaf8f2;
            color: #159b72;
            padding: 7px 10px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 800;
            margin-top: 12px;
        }

        /* FORM */

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .form-group {
            min-width: 0;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            color: #504960;
            font-size: 11px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .required {
            color: var(--danger);
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper>i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #a49bb5;
            font-size: 13px;
            pointer-events: none;
        }

        .input-wrapper textarea~i {
            top: 18px;
            transform: none;
        }

        .form-control {
            display: block;
            width: 100%;
            border: 1px solid #eae6f1;
            background: #fdfcff;
            border-radius: 10px;
            padding: 13px 13px 13px 39px;
            outline: none;
            font-family: inherit;
            font-size: 12px;
            color: var(--text-dark);
            transition: .2s;
        }

        .form-control:focus {
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 3px rgba(112, 65, 210, .08);
        }

        textarea.form-control {
            min-height: 115px;
            resize: vertical;
            line-height: 1.7;
            padding-top: 13px;
        }

        .field-hint {
            display: block;
            font-size: 10px;
            color: var(--text-muted);
            margin-top: 7px;
        }

        .error-message {
            font-size: 10px;
            color: var(--danger);
            margin-top: 7px;
        }

        /* FOTO KONDISI SEBELUM */

        .photo-upload {
            border: 1.5px dashed #d9ccef;
            background: #faf8ff;
            border-radius: 13px;
            padding: 20px;
            transition: .2s;
        }

        .photo-upload:hover {
            border-color: var(--primary);
            background: #f7f3ff;
        }

        .photo-upload input {
            display: none;
        }

        .photo-upload-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 9px;
            cursor: pointer;
            text-align: center;
        }

        .photo-upload-icon {
            width: 48px;
            height: 48px;
            border-radius: 13px;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .photo-upload-label strong {
            font-size: 12px;
            color: var(--text-dark);
        }

        .photo-upload-label span {
            font-size: 10px;
            color: var(--text-muted);
        }

        .photo-preview {
            display: none;
            margin-top: 16px;
        }

        .photo-preview img {
            width: 100%;
            max-height: 230px;
            object-fit: contain;
            background: white;
            border: 1px solid var(--border);
            border-radius: 11px;
        }

        .photo-preview p {
            font-size: 10px;
            color: var(--success);
            margin-top: 8px;
        }

        /* RIGHT COLUMN */

        .summary-panel {
            position: sticky;
            top: 20px;
        }

        .summary-top {
            background: linear-gradient(135deg, #7041d2, #8c66e6);
            border-radius: 13px;
            padding: 19px;
            color: white;
            margin-bottom: 19px;
        }

        .summary-top .icon-circle {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, .18);
            border-radius: 11px;
            margin-bottom: 14px;
        }

        .summary-top h3 {
            font-size: 16px;
            margin-bottom: 7px;
        }

        .summary-top p {
            font-size: 10px;
            line-height: 1.7;
            color: rgba(255, 255, 255, .8);
        }

        .summary-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 19px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            font-size: 11px;
        }

        .summary-row span {
            color: var(--text-muted);
        }

        .summary-row strong {
            text-align: right;
            font-weight: 700;
            max-width: 60%;
            overflow-wrap: anywhere;
        }

        .summary-divider {
            height: 1px;
            background: var(--border);
            margin: 17px 0;
        }

        .status-pending {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #fff5e6;
            color: #b7791f;
            padding: 7px 10px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 800;
        }

        .notice {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: #f7f4ff;
            border: 1px solid #eee7ff;
            border-radius: 11px;
            padding: 13px;
            margin-top: 18px;
        }

        .notice i {
            color: var(--primary);
            margin-top: 2px;
            font-size: 13px;
        }

        .notice p {
            color: #766b8b;
            font-size: 10px;
            line-height: 1.7;
        }

        /* ACTIONS */

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 22px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: none;
            border-radius: 10px;
            padding: 13px 17px;
            font-family: inherit;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .btn-cancel {
            background: #f3f1f7;
            color: #716982;
        }

        .btn-submit {
            flex: 1;
            background: var(--primary);
            color: white;
            box-shadow: 0 5px 13px rgba(112, 65, 210, .17);
        }

        .btn-submit:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-cancel:hover {
            background: #eae6f1;
        }

        /* FOOTER */

        .footer {
            text-align: center;
            color: #a29bae;
            font-size: 10px;
            padding-top: 25px;
        }

        .footer strong {
            color: var(--primary);
        }

        /* RESPONSIVE */

        @media (max-width: 950px) {
            .main-layout {
                grid-template-columns: minmax(0, 1fr) 290px;
            }

            .page-wrapper {
                padding: 25px 20px 40px;
            }
        }

        @media (max-width: 760px) {
            .main-layout {
                grid-template-columns: 1fr;
            }

            .summary-panel {
                position: static;
            }

            .page-intro {
                align-items: flex-start;
            }

            .page-intro h1 {
                font-size: 24px;
            }
        }

        @media (max-width: 520px) {
            .page-wrapper {
                padding: 20px 14px 35px;
            }

            .top-header {
                margin-bottom: 23px;
            }

            .student-mini {
                padding: 7px;
            }

            .student-mini div:last-child {
                display: none;
            }

            .brand-name {
                font-size: 18px;
            }

            .page-intro {
                flex-direction: column;
            }

            .back-button {
                width: 100%;
                justify-content: center;
            }

            .panel {
                padding: 17px;
            }

            .student-details,
            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .equipment-card {
                align-items: flex-start;
                gap: 12px;
            }

            .equipment-image {
                width: 90px;
                height: 95px;
            }

            .equipment-info h3 {
                font-size: 14px;
            }

            .equipment-meta {
                gap: 7px;
                flex-direction: column;
            }

            .verified {
                display: none;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="page-wrapper">

        <!-- HEADER -->
        <header class="top-header">
            <div class="brand">
                <div class="brand-icon">
                    <i class="fa-solid fa-laptop"></i>
                </div>

                <div>
                    <div class="brand-name">Lab<span>Care</span></div>
                    <div class="brand-caption">Sistem Informasi Laboratorium</div>
                </div>
            </div>

            <div class="header-right">
                <div class="student-mini">
                    <div class="mini-avatar">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>
                    <div>
                        <strong>{{ $mahasiswa->nama }}</strong>
                        <span>{{ $mahasiswa->nim }}</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- BREADCRUMB -->
        <div class="breadcrumb">
            <a href="{{ route('portal.mahasiswa.dashboard') }}">Dashboard</a>
            <i class="fa-solid fa-chevron-right" style="font-size:9px;"></i>
            <a href="{{ route('portal.mahasiswa.peminjaman') }}">Peminjaman Alat</a>
            <i class="fa-solid fa-chevron-right" style="font-size:9px;"></i>
            <span class="current">Ajukan Peminjaman</span>
        </div>

        <!-- PAGE INTRO -->
        <section class="page-intro">
            <div>
                <div class="intro-label">
                    <i class="fa-solid fa-file-circle-plus"></i>
                    FORM PENGAJUAN
                </div>

                <h1>Ajukan Peminjaman</h1>

                <p>
                    Silakan lengkapi informasi peminjaman alat laboratorium
                    dengan benar sebelum mengirimkan pengajuan.
                </p>
            </div>

            <a href="{{ route('portal.mahasiswa.peminjaman') }}" class="back-button">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali ke Daftar Alat
            </a>
        </section>

        @if ($errors->any())
            <div class="panel" style="border-color:#ffd5dc;background:#fff5f6;color:#bd334b;">
                <strong style="font-size:12px;">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    Pengajuan belum dapat diproses.
                </strong>
                <p style="font-size:11px;margin-top:6px;">
                    Periksa kembali isian formulir yang ditandai di bawah.
                </p>
            </div>
        @endif

        <!-- MAIN CONTENT -->
        <div class="main-layout">

            <div class="left-column">

                <!-- INFORMASI MAHASISWA -->
                <section class="panel">

                    <div class="panel-heading">
                        <div class="heading-icon">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>

                        <div>
                            <h2>Informasi Mahasiswa</h2>
                            <p>Identitas mahasiswa yang mengajukan peminjaman</p>
                        </div>
                    </div>

                    <div class="student-card">
                        <div class="student-avatar">
                            <i class="fa-solid fa-user"></i>
                        </div>

                        <div>
                            <h3>{{ $mahasiswa->nama }}</h3>
                            <p>Mahasiswa LabCare</p>
                        </div>

                        <div class="verified">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                    </div>

                    <div class="student-details">
                        <div class="detail-item">
                            <span>Nomor Induk Mahasiswa</span>
                            <strong>{{ $mahasiswa->nim }}</strong>
                        </div>

                        <div class="detail-item">
                            <span>Program Studi</span>
                            <strong>{{ $mahasiswa->prodi }}</strong>
                        </div>

                        <div class="detail-item">
                            <span>Kelas</span>
                            <strong>{{ $mahasiswa->kelas }}</strong>
                        </div>

                        <div class="detail-item">
                            <span>Status</span>
                            <strong style="color:var(--success);">Terdaftar</strong>
                        </div>
                    </div>

                </section>

                <!-- INFORMASI ALAT -->
                <section class="panel">

                    <div class="panel-heading">
                        <div class="heading-icon">
                            <i class="fa-solid fa-box-open"></i>
                        </div>

                        <div>
                            <h2>Alat yang Dipilih</h2>
                            <p>Periksa kembali alat yang akan dipinjam</p>
                        </div>
                    </div>

                    <div class="equipment-card">

                        <div class="equipment-image">
                            @if ($alat->foto)
                                <img src="{{ asset('storage/' . $alat->foto) }}" alt="{{ $alat->nama_alat }}">
                            @else
                                <img src="https://placehold.co/300x250/f2edff/7041d2?text=LabCare" alt="Foto alat">
                            @endif
                        </div>

                        <div class="equipment-info">
                            <span class="equipment-code">
                                {{ $alat->kode_alat }}
                            </span>

                            <h3>{{ $alat->nama_alat }}</h3>

                            <div class="equipment-meta">
                                <span>
                                    <i class="fa-solid fa-layer-group"></i>
                                    {{ $alat->category->nama_kategori ?? '-' }}
                                </span>

                                <span>
                                    <i class="fa-solid fa-location-dot"></i>
                                    {{ $alat->ruang->nama_ruang ?? '-' }}
                                </span>
                            </div>

                            <div class="stock-badge">
                                <i class="fa-solid fa-check-circle"></i>
                                {{ $alat->stok }} unit tersedia
                            </div>
                        </div>

                    </div>

                </section>

                <!-- FORM PENGAJUAN -->
                <form action="{{ route('portal.mahasiswa.peminjaman.store', $alat->id) }}" method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    <section class="panel">

                        <div class="panel-heading">
                            <div class="heading-icon">
                                <i class="fa-solid fa-file-pen"></i>
                            </div>

                            <div>
                                <h2>Detail Peminjaman</h2>
                                <p>Lengkapi informasi pengajuan peminjaman</p>
                            </div>
                        </div>

                        <div class="form-grid">

                            <!-- JUMLAH -->
                            <div class="form-group">
                                <label for="jumlah">
                                    Jumlah Alat <span class="required">*</span>
                                </label>

                                <div class="input-wrapper">
                                    <i class="fa-solid fa-boxes-stacked"></i>
                                    <input type="number" class="form-control" id="jumlah" name="jumlah"
                                        min="1" max="{{ $alat->stok }}" value="{{ old('jumlah', 1) }}"
                                        placeholder="Masukkan jumlah" required>
                                </div>

                                <span class="field-hint">
                                    Maksimal {{ $alat->stok }} unit.
                                </span>

                                @error('jumlah')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- TANGGAL PINJAM -->
                            <div class="form-group">
                                <label for="tanggal_pinjam">
                                    Tanggal Pinjam <span class="required">*</span>
                                </label>

                                <div class="input-wrapper">
                                    <i class="fa-solid fa-calendar-days"></i>
                                    <input type="date" class="form-control" id="tanggal_pinjam"
                                        name="tanggal_pinjam" min="{{ now()->toDateString() }}"
                                        value="{{ old('tanggal_pinjam') }}" required>
                                </div>

                                <span class="field-hint">
                                    Tentukan tanggal mulai peminjaman.
                                </span>

                                @error('tanggal_pinjam')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- TANGGAL KEMBALI -->
                            <div class="form-group full">
                                <label for="tanggal_rencana_kembali">
                                    Tanggal Rencana Kembali <span class="required">*</span>
                                </label>

                                <div class="input-wrapper">
                                    <i class="fa-solid fa-calendar-check"></i>
                                    <input type="date" class="form-control" id="tanggal_rencana_kembali"
                                        name="tanggal_rencana_kembali"
                                        min="{{ old('tanggal_pinjam', now()->toDateString()) }}"
                                        value="{{ old('tanggal_rencana_kembali') }}" required>
                                </div>

                                <span class="field-hint">
                                    Masukkan perkiraan tanggal pengembalian alat.
                                </span>

                                @error('tanggal_rencana_kembali')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- TUJUAN -->
                            <div class="form-group full">
                                <label for="tujuan">
                                    Tujuan Peminjaman <span class="required">*</span>
                                </label>

                                <div class="input-wrapper">
                                    <i class="fa-solid fa-align-left"></i>
                                    <textarea class="form-control" id="tujuan" name="tujuan"
                                        placeholder="Jelaskan tujuan penggunaan alat, misalnya untuk praktikum, tugas kuliah, atau kegiatan laboratorium..."
                                        required>{{ old('tujuan') }}</textarea>
                                </div>

                                <span class="field-hint">
                                    Jelaskan secara singkat dan jelas alasan penggunaan alat.
                                </span>

                                @error('tujuan')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- FOTO KONDISI SEBELUM -->
                            <div class="form-group full">

                                <label for="foto_kondisi_sebelum">
                                    Foto Kondisi Alat Sebelum Dipinjam
                                    <span class="required">*</span>
                                </label>

                                <div class="photo-upload">

                                    <label for="foto_kondisi_sebelum" class="photo-upload-label">

                                        <div class="photo-upload-icon">
                                            <i class="fa-solid fa-camera"></i>
                                        </div>

                                        <strong>Pilih atau Unggah Foto Alat</strong>

                                        <span>
                                            Ambil foto kondisi alat sebelum digunakan.
                                        </span>

                                        <span>
                                            Format JPG, JPEG, PNG. Maksimal 2 MB.
                                        </span>

                                    </label>

                                    <input type="file" id="foto_kondisi_sebelum" name="foto_kondisi_sebelum"
                                        accept="image/jpeg,image/png,image/jpg" required>

                                    <div class="photo-preview" id="photoPreview">

                                        <img id="previewImage" src="" alt="Preview foto kondisi alat">

                                        <p>
                                            <i class="fa-solid fa-circle-check"></i>
                                            Foto berhasil dipilih.
                                        </p>

                                    </div>

                                </div>

                                @error('foto_kondisi_sebelum')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror

                            </div>

                        </div>

                        <div class="form-actions">

                            <a href="{{ route('portal.mahasiswa.peminjaman') }}" class="btn btn-cancel">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-submit">
                                <i class="fa-solid fa-paper-plane"></i>
                                Kirim Pengajuan
                            </button>

                        </div>

                    </section>

                </form>

            </div>

            <!-- RIGHT COLUMN -->
            <aside class="right-column">

                <div class="panel summary-panel">

                    <div class="summary-top">
                        <div class="icon-circle">
                            <i class="fa-solid fa-clipboard-check"></i>
                        </div>

                        <h3>Ringkasan Pengajuan</h3>

                        <p>
                            Pastikan informasi peminjaman sudah benar
                            sebelum mengirimkan permohonan.
                        </p>
                    </div>

                    <div class="summary-list">

                        <div class="summary-row">
                            <span>Nama Mahasiswa</span>
                            <strong>{{ $mahasiswa->nama }}</strong>
                        </div>

                        <div class="summary-row">
                            <span>NIM</span>
                            <strong>{{ $mahasiswa->nim }}</strong>
                        </div>

                        <div class="summary-row">
                            <span>Nama Alat</span>
                            <strong>{{ $alat->nama_alat }}</strong>
                        </div>

                        <div class="summary-row">
                            <span>Kode Alat</span>
                            <strong>{{ $alat->kode_alat }}</strong>
                        </div>

                        <div class="summary-row">
                            <span>Stok Tersedia</span>
                            <strong>{{ $alat->stok }} unit</strong>
                        </div>

                    </div>

                    <div class="summary-divider"></div>

                    <div class="summary-row">
                        <span>Status Pengajuan</span>
                        <strong>
                            <span class="status-pending">
                                <i class="fa-solid fa-clock"></i>
                                Menunggu
                            </span>
                        </strong>
                    </div>

                    <div class="notice">
                        <i class="fa-solid fa-circle-info"></i>
                        <p>
                            Setelah dikirim, pengajuan akan diperiksa oleh petugas.
                            Kamu dapat melihat perkembangan status melalui halaman riwayat peminjaman.
                        </p>
                    </div>

                </div>

            </aside>

        </div>

        <!-- FOOTER -->
        <footer class="footer">
            © {{ date('Y') }} <strong>LabCare</strong> · Sistem Informasi Peminjaman Alat Laboratorium
        </footer>

    </div>

    <script>
        // Tanggal kembali tidak boleh sebelum tanggal pinjam
        const tanggalPinjam = document.getElementById('tanggal_pinjam');
        const tanggalKembali = document.getElementById('tanggal_rencana_kembali');

        function updateTanggalKembali() {
            if (tanggalPinjam.value) {
                tanggalKembali.min = tanggalPinjam.value;

                if (
                    tanggalKembali.value &&
                    tanggalKembali.value < tanggalPinjam.value
                ) {
                    tanggalKembali.value = tanggalPinjam.value;
                }
            }
        }

        tanggalPinjam.addEventListener('change', updateTanggalKembali);
        updateTanggalKembali();

        // Preview foto kondisi alat sebelum dipinjam
        const inputFoto = document.getElementById('foto_kondisi_sebelum');
        const photoPreview = document.getElementById('photoPreview');
        const previewImage = document.getElementById('previewImage');

        inputFoto.addEventListener('change', function() {

            const file = this.files[0];

            if (!file) {
                photoPreview.style.display = 'none';
                return;
            }

            if (!['image/jpeg', 'image/png', 'image/jpg'].includes(file.type)) {
                alert('Format foto harus JPG, JPEG, atau PNG.');
                this.value = '';
                photoPreview.style.display = 'none';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran foto maksimal 2 MB.');
                this.value = '';
                photoPreview.style.display = 'none';
                return;
            }

            const reader = new FileReader();

            reader.onload = function(event) {
                previewImage.src = event.target.result;
                photoPreview.style.display = 'block';
            };

            reader.readAsDataURL(file);
        });
    </script>

</body>

</html>
