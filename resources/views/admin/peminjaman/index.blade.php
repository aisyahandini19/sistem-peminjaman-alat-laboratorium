@extends('layouts.dashboard')

@section('title', 'Data Peminjaman')
@section('heading', 'Data Peminjaman')
@section('hide-page-heading', true)

@section('content')

    <style>
        .peminjaman-page {
            color: #292344;
        }

        .peminjaman-page * {
            box-sizing: border-box;
        }

        /* Banner */
        .pmj-banner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 155px;
            padding: 28px 35px;
            margin-bottom: 22px;
            border-radius: 17px;
            color: white;
            background: linear-gradient(110deg, #513091, #7950d1, #ad8bf0);
            overflow: hidden;
        }

        .pmj-banner h2 {
            font-size: 27px;
            font-weight: 750;
            margin: 0 0 8px;
        }

        .pmj-banner p {
            margin: 0;
            color: #eee7ff;
            font-size: 14px;
        }

        .pmj-banner-icon {
            font-size: 85px;
            color: white;
            opacity: .85;
            margin-right: 45px;
            transform: rotate(-7deg);
        }

        /* Statistik */
        .pmj-statistics {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 20px;
        }

        .pmj-stat-card {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            background: white;
            border: 1px solid #eee8fa;
            border-radius: 13px;
            box-shadow: 0 4px 15px #40247708;
        }

        .pmj-stat-icon {
            display: flex;
            flex-shrink: 0;
            width: 43px;
            height: 43px;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 18px;
        }

        .pmj-stat-icon.purple {
            background: #f0e9ff;
            color: #7448c5;
        }

        .pmj-stat-icon.orange {
            background: #fff2df;
            color: #e69a27;
        }

        .pmj-stat-icon.green {
            background: #e5f8ef;
            color: #239568;
        }

        .pmj-stat-icon.red {
            background: #ffeaed;
            color: #df5366;
        }

        .pmj-stat-card strong {
            display: block;
            font-size: 21px;
            color: #513091;
        }

        .pmj-stat-card span {
            color: #89849c;
            font-size: 11px;
        }

        /* Panel */
        .pmj-panel {
            background: white;
            border: 1px solid #eeeaf6;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 5px 20px #30205b08;
        }

        .pmj-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 22px;
        }

        .pmj-toolbar h3 {
            margin: 0 0 5px;
            font-size: 18px;
            font-weight: 700;
        }

        .pmj-toolbar p {
            margin: 0;
            font-size: 12px;
            color: #9290a5;
        }

        /* Pencarian dan filter */
        .pmj-controls {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding: 0 22px 19px;
        }

        .pmj-search {
            position: relative;
            flex: 1;
            min-width: 210px;
        }

        .pmj-search i {
            position: absolute;
            top: 14px;
            left: 14px;
            color: #9184ad;
        }

        .pmj-search input,
        .pmj-select {
            width: 100%;
            height: 43px;
            border: 1px solid #e7e1f2;
            border-radius: 10px;
            background: #fcfbff;
            padding: 0 13px;
            outline: none;
            color: #44365f;
            font-size: 13px;
        }

        .pmj-search input {
            padding-left: 39px;
        }

        .pmj-search input:focus,
        .pmj-select:focus {
            border-color: #8054d2;
            box-shadow: 0 0 0 3px #8054d21a;
        }

        .pmj-filter {
            width: 170px;
        }

        .pmj-btn-search,
        .pmj-btn-reset {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 43px;
            padding: 0 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .pmj-btn-search {
            border: 0;
            color: white;
            background: #59349e;
        }

        .pmj-btn-search:hover {
            background: #7048bd;
        }

        .pmj-btn-reset {
            border: 1px solid #e7e1f2;
            color: #66577f;
            background: white;
        }

        .pmj-btn-reset:hover {
            background: #f7f3ff;
        }

        /* Tabel */
        .pmj-table-wrap {
            overflow-x: auto;
        }

        .pmj-table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
        }

        .pmj-table thead {
            color: white;
            background: #56349b;
        }

        .pmj-table th {
            padding: 15px 13px;
            font-size: 12px;
            font-weight: 650;
            text-align: left;
            white-space: nowrap;
        }

        .pmj-table td {
            padding: 13px;
            border-bottom: 1px solid #f0edf6;
            font-size: 12px;
            vertical-align: middle;
        }

        .pmj-table tbody tr:hover {
            background: #faf8ff;
        }

        .pmj-number {
            color: #77718b;
            font-weight: 600;
        }

        .pmj-code {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 7px;
            color: #6744a7;
            background: #f0eaff;
            font-size: 11px;
            font-weight: 700;
        }

        .pmj-name {
            color: #30254b;
            font-weight: 650;
        }

        .pmj-nim {
            color: #746c88;
            font-weight: 600;
        }

        .pmj-date {
            color: #625b75;
            white-space: nowrap;
        }

        .pmj-tools {
            margin: 0;
            padding-left: 16px;
            color: #625b75;
        }

        .pmj-tools li {
            margin: 3px 0;
        }

        .pmj-quantity {
            color: #8051d5;
            font-weight: 700;
        }

        /* Status */
        .pmj-status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 650;
            white-space: nowrap;
        }

        .pmj-status.menunggu {
            color: #b7791f;
            background: #fff3d9;
        }

        .pmj-status.disetujui {
            color: #18845c;
            background: #e3f8ed;
        }

        .pmj-status.ditolak {
            color: #c43d50;
            background: #ffeaed;
        }

        .pmj-status.dipinjam {
            color: #2865b0;
            background: #e7f0ff;
        }

        .pmj-status.selesai {
            color: #18764e;
            background: #e1f7e9;
        }

        .pmj-status.lainnya {
            color: #6744a7;
            background: #f0eaff;
        }

        /* Aksi */
        .pmj-action-group {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: center;
            gap: 7px;
            white-space: nowrap;
        }

        .pmj-action-group form {
            display: inline-flex;
            margin: 0;
            padding: 0;
        }

        .pmj-icon-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 35px;
            height: 35px;
            padding: 0;
            border: none;
            border-radius: 9px;
            color: white;
            font-size: 13px;
            text-decoration: none;
            cursor: pointer;
            transition: all .2s ease;
        }

        .pmj-icon-btn:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 9px #30205b20;
        }

        .pmj-icon-btn.detail {
            background: #8051d5;
        }

        .pmj-icon-btn.detail:hover {
            background: #6840b5;
        }

        .pmj-icon-btn.approve {
            background: #239568;
        }

        .pmj-icon-btn.approve:hover {
            background: #187a54;
        }

        .pmj-icon-btn.reject {
            background: #df5366;
        }

        .pmj-icon-btn.reject:hover {
            background: #c83e52;
        }

        .pmj-icon-btn.borrowed {
            background: #3677c8;
        }

        .pmj-icon-btn.borrowed:hover {
            background: #2861a7;
        }

        /* Simbol ikon tanpa Font Awesome */
        .pmj-icon-btn .action-symbol {
            display: inline-block;
            font-family: Arial, sans-serif;
            font-size: 19px;
            font-weight: bold;
            line-height: 1;
        }

        .pmj-icon-btn.detail .action-symbol {
            font-size: 20px;
        }

        .pmj-icon-btn.borrowed .action-symbol {
            font-size: 19px;
        }

        /* Data kosong */
        .pmj-empty {
            padding: 45px 15px !important;
            text-align: center;
            color: #9690a5;
        }

        .pmj-empty i {
            display: block;
            margin-bottom: 12px;
            color: #a58bd7;
            font-size: 35px;
        }

        /* Footer dan pagination */
        .pmj-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding: 17px 22px;
            color: #817a93;
            font-size: 12px;
        }

        .pmj-pagination {
            padding: 15px 22px;
        }

        /* Pesan */
        .pmj-alert {
            padding: 13px 16px;
            margin-bottom: 15px;
            border-radius: 10px;
            font-size: 13px;
        }

        .pmj-alert.success {
            color: #18764e;
            background: #e8f8f0;
        }

        .pmj-alert.danger {
            color: #b83242;
            background: #fff0f0;
        }

        /* Responsive */
        @media(max-width: 900px) {
            .pmj-statistics {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px) {
            .pmj-banner {
                padding: 23px;
            }

            .pmj-banner h2 {
                font-size: 22px;
            }

            .pmj-banner-icon {
                font-size: 50px;
                margin-right: 0;
            }

            .pmj-statistics {
                grid-template-columns: 1fr 1fr;
            }

            .pmj-controls {
                align-items: stretch;
            }

            .pmj-search,
            .pmj-filter,
            .pmj-btn-search,
            .pmj-btn-reset {
                width: 100%;
            }
        }
    </style>

    <div class="peminjaman-page">

        {{-- Pesan berhasil --}}
        @if (session('success'))
            <div class="pmj-alert success">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- Pesan kesalahan --}}
        @if (session('error'))
            <div class="pmj-alert danger">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="pmj-alert danger">
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin:8px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Banner --}}
        <div class="pmj-banner">
            <div>
                <h2>
                    <i class="fa-solid fa-clipboard-list"></i>
                    &nbsp; Data Peminjaman
                </h2>
                <p>Kelola dan pantau pengajuan peminjaman alat laboratorium LabCare</p>
            </div>

            <div class="pmj-banner-icon">
                <i class="fa-solid fa-laptop-file"></i>
            </div>
        </div>

        {{-- Statistik --}}
        <div class="pmj-statistics">

            <div class="pmj-stat-card">
                <div class="pmj-stat-icon purple">
                    <i class="fa-solid fa-clipboard-list"></i>
                </div>
                <div>
                    <strong>{{ $totalPeminjaman }}</strong>
                    <span>Total Peminjaman</span>
                </div>
            </div>

            <div class="pmj-stat-card">
                <div class="pmj-stat-icon orange">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div>
                    <strong>{{ $menunggu }}</strong>
                    <span>Menunggu</span>
                </div>
            </div>

            <div class="pmj-stat-card">
                <div class="pmj-stat-icon green">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div>
                    <strong>{{ $disetujui }}</strong>
                    <span>Disetujui</span>
                </div>
            </div>

            <div class="pmj-stat-card">
                <div class="pmj-stat-icon red">
                    <i class="fa-solid fa-circle-xmark"></i>
                </div>
                <div>
                    <strong>{{ $ditolak }}</strong>
                    <span>Ditolak</span>
                </div>
            </div>

        </div>

        {{-- Panel daftar --}}
        <div class="pmj-panel">

            <div class="pmj-toolbar">
                <div>
                    <h3>Daftar Peminjaman</h3>
                    <p>Informasi pengajuan peminjaman alat laboratorium</p>
                </div>
            </div>

            {{-- Pencarian dan filter --}}
            <form action="{{ request()->url() }}" method="GET">
                <div class="pmj-controls">

                    <div class="pmj-search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" name="cari" value="{{ request('cari') }}"
                            placeholder="Cari NIM atau nama mahasiswa...">
                    </div>

                    <div class="pmj-filter">
                        <select name="status" class="pmj-select">
                            <option value="">Semua Status</option>

                            <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>
                                Menunggu
                            </option>

                            <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>
                                Disetujui
                            </option>

                            <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>
                                Ditolak
                            </option>

                            <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>
                                Dipinjam
                            </option>

                            <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>
                                Selesai
                            </option>
                        </select>
                    </div>

                    <button type="submit" class="pmj-btn-search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        Cari
                    </button>

                    <a href="{{ request()->url() }}" class="pmj-btn-reset">
                        <i class="fa-solid fa-rotate-left"></i>
                        Reset
                    </a>

                </div>
            </form>

            {{-- Tabel --}}
            <div class="pmj-table-wrap">
                <table class="pmj-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Peminjaman</th>
                            <th>Mahasiswa</th>
                            <th>Daftar Alat</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Rencana Kembali</th>
                            <th>Status</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($peminjaman as $item)

                            @php
                                $statusClass = match (strtolower($item->status)) {
                                    'menunggu' => 'menunggu',
                                    'disetujui' => 'disetujui',
                                    'ditolak' => 'ditolak',
                                    'dipinjam' => 'dipinjam',
                                    'selesai' => 'selesai',
                                    default => 'lainnya',
                                };
                            @endphp

                            <tr>

                                {{-- Nomor --}}
                                <td class="pmj-number">
                                    {{ $peminjaman->firstItem() + $loop->index }}
                                </td>

                                {{-- Kode peminjaman --}}
                                <td>
                                    <span class="pmj-code">
                                        PMJ-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>

                                {{-- Mahasiswa --}}
                                <td>
                                    <div class="pmj-name">
                                        {{ $item->mahasiswa->nama ?? 'Mahasiswa tidak ditemukan' }}
                                    </div>
                                    <div class="pmj-nim">
                                        {{ $item->mahasiswa->nim ?? '-' }}
                                    </div>
                                </td>

                                {{-- Daftar alat --}}
                                <td>
                                    @if ($item->detailPeminjaman->count())
                                        <ul class="pmj-tools">
                                            @foreach ($item->detailPeminjaman as $detail)
                                                <li>
                                                    {{ $detail->alat->nama_alat ?? 'Alat tidak ditemukan' }}
                                                    <span class="pmj-quantity">
                                                        ({{ $detail->jumlah }} unit)
                                                    </span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <span style="color:#9690a5;">
                                            Belum ada detail alat
                                        </span>
                                    @endif
                                </td>

                                {{-- Tanggal pengajuan --}}
                                <td class="pmj-date">
                                    {{ $item->tanggal_pengajuan ? $item->tanggal_pengajuan->format('d-m-Y') : '-' }}
                                </td>

                                {{-- Tanggal rencana kembali --}}
                                <td class="pmj-date">
                                    {{ $item->tanggal_rencana_kembali ? $item->tanggal_rencana_kembali->format('d-m-Y') : '-' }}
                                </td>

                                {{-- Status --}}
                                <td>
                                    <span class="pmj-status {{ $statusClass }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>

                                {{-- Aksi ikon --}}
                                <td>
                                    <div class="pmj-action-group">

                                        {{-- Detail Transaksi --}}
                                        <a href="{{ route('transaksi.detail', $item->id) }}" class="pmj-icon-btn detail"
                                            title="Detail Transaksi" aria-label="Detail Transaksi">
                                            <span class="action-symbol">&#128065;</span>
                                        </a>

                                        {{-- Jika status masih menunggu --}}
                                        @if ($item->status === 'menunggu')
                                            {{-- Setujui --}}
                                            <form action="{{ route('peminjaman.setujui', $item->id) }}" method="POST"
                                                onsubmit="return confirm('Apakah kamu yakin ingin menyetujui pengajuan ini?')">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="pmj-icon-btn approve"
                                                    title="Setujui Pengajuan" aria-label="Setujui Pengajuan">
                                                    <span class="action-symbol">&#10003;</span>
                                                </button>
                                            </form>

                                            {{-- Tolak --}}
                                            <form action="{{ route('peminjaman.tolak', $item->id) }}" method="POST"
                                                onsubmit="return confirm('Apakah kamu yakin ingin menolak pengajuan ini?')">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="pmj-icon-btn reject" title="Tolak Pengajuan"
                                                    aria-label="Tolak Pengajuan">
                                                    <span class="action-symbol">&#10005;</span>
                                                </button>
                                            </form>

                                            {{-- Jika sudah disetujui --}}
                                        @elseif ($item->status === 'disetujui')
                                            {{-- Tandai dipinjam --}}
                                            <form action="{{ route('peminjaman.tandai-dipinjam', $item->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Pastikan alat sudah diserahkan kepada mahasiswa. Tandai sebagai dipinjam?')">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="pmj-icon-btn borrowed" title="Tandai Dipinjam"
                                                    aria-label="Tandai Dipinjam">
                                                    <span class="action-symbol">&#9633;</span>
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="pmj-empty">
                                    <i class="fa-solid fa-clipboard-list"></i>
                                    <strong>Belum ada data peminjaman</strong>
                                    <div>
                                        Data pengajuan peminjaman mahasiswa akan tampil di sini.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Footer --}}
            <div class="pmj-footer">
                <span>
                    Total data ditemukan: {{ $peminjaman->total() }} peminjaman
                </span>
                <span>LabCare &mdash; Data Peminjaman</span>
            </div>

            {{-- Pagination --}}
            @if ($peminjaman->hasPages())
                <div class="pmj-pagination">
                    {{ $peminjaman->links() }}
                </div>
            @endif

        </div>

    </div>

@endsection
