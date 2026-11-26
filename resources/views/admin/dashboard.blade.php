@extends('layouts.dashboard')
@section('title', 'Dashboard Admin')
@section('heading', 'Dashboard')

@section('content')

    <style>
        .lc-dashboard {
            color: #29243b;
            font-family: Arial, sans-serif;
        }

        .lc-topline {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .lc-subtitle {
            color: #8b879a;
            font-size: 12px;
            margin-top: 5px;
        }

        .lc-filter {
            border: 1px solid #d9d0f4;
            border-radius: 8px;
            padding: 9px 14px;
            color: #6244b8;
            background: #fff;
            font-size: 12px;
        }

        .lc-section-title {
            font-size: 14px;
            font-weight: 700;
            margin: 0 0 13px;
        }

        .lc-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 13px;
            margin-bottom: 20px;
        }

        .lc-card {
            background: #fff;
            border: 1px solid #eeeaf5;
            border-radius: 12px;
            padding: 16px;
            min-width: 0;
            box-shadow: 0 3px 12px rgba(49, 33, 89, .035);
        }

        .lc-stat-head {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .lc-icon {
            width: 35px;
            height: 35px;
            border-radius: 9px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 17px;
            flex-shrink: 0;
        }

        .lc-blue {
            background: #e5efff;
            color: #2873db;
        }

        .lc-green {
            background: #def8ed;
            color: #159c69;
        }

        .lc-orange {
            background: #fff0d5;
            color: #e39b18;
        }

        .lc-red {
            background: #ffe7e7;
            color: #e14b52;
        }

        .lc-purple {
            background: #eee7ff;
            color: #7954d8;
        }

        .lc-stat-label {
            font-size: 12px;
            color: #858095;
            line-height: 1.5;
        }

        .lc-stat-value {
            font-size: 25px;
            font-weight: 700;
            margin-top: 3px;
            overflow-wrap: anywhere;
        }

        .lc-stat-note {
            font-size: 11px;
            color: #9691a3;
            margin-top: 6px;
        }

        .lc-main-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) minmax(250px, 1fr);
            gap: 16px;
            margin-bottom: 18px;
        }

        .lc-lower-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) minmax(230px, .8fr);
            gap: 16px;
        }

        .lc-card-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .lc-card-title h3 {
            font-size: 14px;
            margin: 0;
        }

        .lc-small-link {
            color: #6e4ed1;
            font-size: 11px;
            text-decoration: none;
            white-space: nowrap;
        }

        .lc-empty {
            min-height: 150px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: #928da0;
            font-size: 12px;
            gap: 8px;
            padding: 15px;
        }

        .lc-empty-icon {
            font-size: 27px;
            color: #9b83e3;
        }

        .lc-table-wrap {
            overflow-x: auto;
        }

        .lc-table {
            border-collapse: collapse;
            width: 100%;
            min-width: 440px;
            font-size: 12px;
        }

        .lc-table th {
            text-align: left;
            padding: 11px 10px;
            background: #f1ebff;
            color: #57418f;
            font-weight: 600;
            white-space: nowrap;
        }

        .lc-table td {
            padding: 13px 10px;
            border-bottom: 1px solid #f0edf5;
            color: #625d70;
        }

        .lc-table tbody tr:last-child td {
            border-bottom: none;
        }

        .lc-category-list {
            display: flex;
            flex-direction: column;
            gap: 17px;
        }

        .lc-category-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            font-size: 12px;
        }

        .lc-category-name {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #696478;
        }

        .lc-dot {
            width: 9px;
            height: 9px;
            border-radius: 3px;
            background: #8664df;
            flex-shrink: 0;
        }

        .lc-category-count {
            font-weight: 700;
            color: #383149;
        }

        .lc-category-empty {
            color: #918b9e;
            font-size: 12px;
            text-align: center;
            padding: 25px 8px;
        }

        @media (max-width: 1100px) {
            .lc-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .lc-main-grid,
            .lc-lower-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 520px) {
            .lc-stats {
                grid-template-columns: 1fr;
            }

            .lc-stat-value {
                font-size: 22px;
            }
        }
    </style>

    <div class="lc-dashboard">

        {{-- Judul dashboard --}}
        <div class="lc-topline">
            <div>
                <div class="lc-section-title" style="font-size: 18px; margin-bottom: 0;">
                    Ringkasan LabCare
                </div>
                <div class="lc-subtitle">
                    Informasi inventaris dan aktivitas laboratorium
                </div>
            </div>

            <button class="lc-filter" type="button" onclick="window.location.reload()">
                ↻ Perbarui Data
            </button>
        </div>

        {{-- Statistik utama --}}
        <div class="lc-section-title">Inventaris Laboratorium</div>

        <div class="lc-stats">

            <div class="lc-card">
                <div class="lc-stat-head">
                    <div class="lc-icon lc-blue">▣</div>
                    <div class="lc-stat-label">Total Jenis Alat</div>
                </div>
                <div class="lc-stat-value">
                    {{ number_format($statistik['jenis_alat'] ?? 0) }}
                </div>
                <div class="lc-stat-note">Jenis inventaris terdaftar</div>
            </div>

            <div class="lc-card">
                <div class="lc-stat-head">
                    <div class="lc-icon lc-green">✓</div>
                    <div class="lc-stat-label">Total Stok Alat</div>
                </div>
                <div class="lc-stat-value">
                    {{ number_format($statistik['total_stok'] ?? 0) }}
                </div>
                <div class="lc-stat-note">Jumlah seluruh unit alat</div>
            </div>

            <div class="lc-card">
                <div class="lc-stat-head">
                    <div class="lc-icon lc-orange">⇄</div>
                    <div class="lc-stat-label">Peminjaman Aktif</div>
                </div>
                <div class="lc-stat-value">
                    {{ number_format($statistik['peminjaman_aktif'] ?? 0) }}
                </div>
                <div class="lc-stat-note">Transaksi belum selesai</div>
            </div>

            <div class="lc-card">
                <div class="lc-stat-head">
                    <div class="lc-icon lc-red">▤</div>
                    <div class="lc-stat-label">Ruang Laboratorium</div>
                </div>
                <div class="lc-stat-value">
                    {{ number_format($statistik['total_ruang'] ?? 0) }}
                </div>
                <div class="lc-stat-note">Lokasi penyimpanan alat</div>
            </div>

        </div>

        {{-- Grafik dan ringkasan --}}
        <div class="lc-main-grid">

            <div class="lc-card">
                <div class="lc-card-title">
                    <h3>Aktivitas Peminjaman</h3>
                    <span class="lc-subtitle">Ringkasan bulanan</span>
                </div>

                <div class="lc-empty">
                    <div class="lc-empty-icon">▥</div>
                    <strong>Grafik peminjaman</strong>
                    <span>
                        Grafik akan ditampilkan setelah data transaksi
                        dan tanggal peminjaman dihubungkan.
                    </span>
                </div>
            </div>

            <div class="lc-card">
                <div class="lc-card-title">
                    <h3>Ringkasan Inventaris</h3>
                    <span class="lc-icon lc-purple">▦</span>
                </div>

                <div class="lc-category-list">
                    <div class="lc-category-row">
                        <div class="lc-category-name">
                            <span class="lc-dot"></span>
                            Jenis alat terdaftar
                        </div>
                        <span class="lc-category-count">
                            {{ number_format($statistik['jenis_alat'] ?? 0) }}
                        </span>
                    </div>

                    <div class="lc-category-row">
                        <div class="lc-category-name">
                            <span class="lc-dot" style="background:#24b88a"></span>
                            Total unit alat
                        </div>
                        <span class="lc-category-count">
                            {{ number_format($statistik['total_stok'] ?? 0) }}
                        </span>
                    </div>

                    <div class="lc-category-row">
                        <div class="lc-category-name">
                            <span class="lc-dot" style="background:#efa934"></span>
                            Ruang laboratorium
                        </div>
                        <span class="lc-category-count">
                            {{ number_format($statistik['total_ruang'] ?? 0) }}
                        </span>
                    </div>
                </div>
            </div>

        </div>

        {{-- Tabel transaksi terbaru --}}
        <div class="lc-lower-grid">

            <div class="lc-card">
                <div class="lc-card-title">
                    <h3>Aktivitas Transaksi Terbaru</h3>
                    <a href="{{ url('/ruang-laboratorium') }}" class="lc-small-link">
                        Kelola Ruang →
                    </a>
                </div>

                <div class="lc-table-wrap">
                    <table class="lc-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Informasi</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="4">
                                    <div class="lc-empty" style="min-height: 100px;">
                                        <div class="lc-empty-icon">▤</div>
                                        <strong>Belum ada transaksi untuk ditampilkan</strong>
                                        <span>
                                            Aktivitas akan muncul setelah transaksi
                                            peminjaman tersedia.
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="lc-card">
                <div class="lc-card-title">
                    <h3>Akses Cepat</h3>
                </div>

                <div class="lc-category-list">
                    <a href="{{ route('alat.index') }}" class="lc-small-link">
                        ▣ &nbsp; Kelola Data Alat →
                    </a>

                    <a href="{{ url('/ruang-laboratorium') }}" class="lc-small-link">
                        ▤ &nbsp; Ruang Laboratorium →
                    </a>

                    <a href="{{ url('/admin/dashboard') }}" class="lc-small-link">
                        ◫ &nbsp; Dashboard Admin →
                    </a>
                </div>
            </div>

        </div>

    </div>

@endsection
