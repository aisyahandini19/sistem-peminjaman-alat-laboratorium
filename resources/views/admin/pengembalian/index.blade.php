@extends('layouts.dashboard')

@section('title', 'Data Pengembalian')
@section('heading', 'Data Pengembalian')
@section('hide-page-heading', true)

@section('content')

    <style>
        .pengembalian-page {
            color: #292344;
        }

        .pengembalian-page * {
            box-sizing: border-box;
        }

        /* Banner */
        .png-banner {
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

        .png-banner h2 {
            font-size: 27px;
            font-weight: 750;
            margin: 0 0 8px;
        }

        .png-banner p {
            margin: 0;
            color: #eee7ff;
            font-size: 14px;
        }

        .png-banner-icon {
            font-size: 85px;
            color: white;
            opacity: .85;
            margin-right: 45px;
            transform: rotate(-7deg);
        }

        /* Statistik */
        .png-statistics {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 20px;
        }

        .png-stat-card {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            background: white;
            border: 1px solid #eee8fa;
            border-radius: 13px;
            box-shadow: 0 4px 15px #40247708;
        }

        .png-stat-icon {
            display: flex;
            flex-shrink: 0;
            width: 43px;
            height: 43px;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 18px;
        }

        .png-stat-icon.purple {
            background: #f0e9ff;
            color: #7448c5;
        }

        .png-stat-icon.green {
            background: #e5f8ef;
            color: #239568;
        }

        .png-stat-icon.orange {
            background: #fff2df;
            color: #e69a27;
        }

        .png-stat-card strong {
            display: block;
            font-size: 21px;
            color: #513091;
        }

        .png-stat-card span {
            color: #89849c;
            font-size: 11px;
        }

        /* Panel */
        .png-panel {
            background: white;
            border: 1px solid #eeeaf6;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 5px 20px #30205b08;
        }

        .png-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 22px;
        }

        .png-toolbar h3 {
            margin: 0 0 5px;
            font-size: 18px;
            font-weight: 700;
        }

        .png-toolbar p {
            margin: 0;
            font-size: 12px;
            color: #9290a5;
        }

        /* Pencarian */
        .png-controls {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding: 0 22px 19px;
        }

        .png-search {
            position: relative;
            flex: 1;
            min-width: 210px;
        }

        .png-search i {
            position: absolute;
            top: 14px;
            left: 14px;
            color: #9184ad;
        }

        .png-search input {
            width: 100%;
            height: 43px;
            border: 1px solid #e7e1f2;
            border-radius: 10px;
            background: #fcfbff;
            padding: 0 13px 0 39px;
            outline: none;
            color: #44365f;
            font-size: 13px;
        }

        .png-search input:focus {
            border-color: #8054d2;
            box-shadow: 0 0 0 3px #8054d21a;
        }

        .png-btn-search,
        .png-btn-reset {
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

        .png-btn-search {
            border: 0;
            color: white;
            background: #59349e;
        }

        .png-btn-search:hover {
            background: #7048bd;
        }

        .png-btn-reset {
            border: 1px solid #e7e1f2;
            color: #66577f;
            background: white;
        }

        .png-btn-reset:hover {
            background: #f7f3ff;
        }

        /* Tabel */
        .png-table-wrap {
            overflow-x: auto;
        }

        .png-table {
            width: 100%;
            min-width: 1000px;
            border-collapse: collapse;
        }

        .png-table thead {
            color: white;
            background: #56349b;
        }

        .png-table th {
            padding: 15px 13px;
            font-size: 12px;
            font-weight: 650;
            text-align: left;
            white-space: nowrap;
        }

        .png-table td {
            padding: 13px;
            border-bottom: 1px solid #f0edf6;
            font-size: 12px;
            vertical-align: middle;
        }

        .png-table tbody tr:hover {
            background: #faf8ff;
        }

        .png-number {
            color: #77718b;
            font-weight: 600;
        }

        .png-code {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 7px;
            color: #6744a7;
            background: #f0eaff;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .png-name {
            color: #30254b;
            font-weight: 650;
        }

        .png-nim {
            color: #746c88;
            font-weight: 600;
            font-size: 11px;
        }

        .png-date {
            color: #625b75;
            white-space: nowrap;
        }

        .png-quantity {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 7px;
            color: #18845c;
            background: #e3f8ed;
            font-size: 11px;
            font-weight: 650;
            white-space: nowrap;
        }

        /* Tombol aksi */
        .png-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 33px;
            padding: 0 11px;
            border: 0;
            border-radius: 8px;
            color: white;
            background: #8051d5;
            text-decoration: none;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .png-action:hover {
            color: white;
            background: #7043c1;
        }

        .png-empty {
            padding: 45px 15px !important;
            text-align: center;
            color: #9690a5;
        }

        .png-empty i {
            display: block;
            margin-bottom: 12px;
            color: #a58bd7;
            font-size: 35px;
        }

        /* Footer */
        .png-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding: 17px 22px;
            color: #817a93;
            font-size: 12px;
        }

        .png-pagination {
            padding: 15px 22px;
        }

        @media(max-width: 900px) {
            .png-statistics {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px) {
            .png-banner {
                padding: 23px;
            }

            .png-banner h2 {
                font-size: 22px;
            }

            .png-banner-icon {
                font-size: 50px;
                margin-right: 0;
            }

            .png-statistics {
                grid-template-columns: 1fr 1fr;
            }

            .png-controls {
                align-items: stretch;
            }

            .png-search,
            .png-btn-search,
            .png-btn-reset {
                width: 100%;
            }
        }
    </style>

    <div class="pengembalian-page">

        {{-- Banner --}}
        <div class="png-banner">
            <div>
                <h2>
                    <i class="fa-solid fa-rotate-left"></i>
                    &nbsp; Data Pengembalian
                </h2>
                <p>Kelola dan pantau transaksi pengembalian alat laboratorium LabCare</p>
            </div>

            <div class="png-banner-icon">
                <i class="fa-solid fa-box-open"></i>
            </div>
        </div>

        {{-- Statistik --}}
        <div class="png-statistics">

            <div class="png-stat-card">
                <div class="png-stat-icon purple">
                    <i class="fa-solid fa-clipboard-list"></i>
                </div>
                <div>
                    <strong>{{ $totalPengembalian }}</strong>
                    <span>Total Pengembalian</span>
                </div>
            </div>

            <div class="png-stat-card">
                <div class="png-stat-icon green">
                    <i class="fa-solid fa-box-open"></i>
                </div>
                <div>
                    <strong>{{ $totalDetail }}</strong>
                    <span>Total Detail Alat</span>
                </div>
            </div>

            <div class="png-stat-card">
                <div class="png-stat-icon orange">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div>
                    <strong>{{ $menungguPengembalian }}</strong>
                    <span>Belum Dikembalikan</span>
                </div>
            </div>

        </div>

        {{-- Panel daftar --}}
        <div class="png-panel">

            <div class="png-toolbar">
                <div>
                    <h3>Daftar Pengembalian</h3>
                    <p>Informasi transaksi pengembalian alat laboratorium</p>
                </div>
            </div>

            {{-- Pencarian --}}
            <form action="{{ route('pengembalian.index') }}" method="GET">
                <div class="png-controls">

                    <div class="png-search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" name="cari" value="{{ request('cari') }}"
                            placeholder="Cari NIM atau nama mahasiswa...">
                    </div>

                    <button type="submit" class="png-btn-search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        Cari
                    </button>

                    <a href="{{ route('pengembalian.index') }}" class="png-btn-reset">
                        <i class="fa-solid fa-rotate-left"></i>
                        Reset
                    </a>

                </div>
            </form>

            {{-- Tabel --}}
            <div class="png-table-wrap">
                <table class="png-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Pengembalian</th>
                            <th>Mahasiswa</th>
                            <th>Tanggal Pengembalian</th>
                            <th>Petugas</th>
                            <th>Jumlah Jenis Alat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pengembalian as $item)
                            <tr>
                                {{-- Nomor --}}
                                <td class="png-number">
                                    {{ $pengembalian->firstItem() + $loop->index }}
                                </td>

                                {{-- Kode pengembalian --}}
                                <td>
                                    <span class="png-code">
                                        PNG-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>

                                {{-- Mahasiswa --}}
                                <td>
                                    <div class="png-name">
                                        {{ $item->peminjaman?->mahasiswa?->nama ?? '-' }}
                                    </div>
                                    <div class="png-nim">
                                        {{ $item->peminjaman?->mahasiswa?->nim ?? '-' }}
                                    </div>
                                </td>

                                {{-- Tanggal pengembalian --}}
                                <td class="png-date">
                                    {{ $item->tanggal_pengembalian?->format('d-m-Y') ?? '-' }}
                                </td>

                                {{-- Petugas --}}
                                <td>
                                    {{ $item->petugas?->name ?? '-' }}
                                </td>

                                {{-- Jumlah jenis alat --}}
                                <td>
                                    <span class="png-quantity">
                                        {{ $item->detailPengembalian->count() }} jenis
                                    </span>
                                </td>

                                {{-- Aksi --}}
                                <td>
                                    <a href="{{ route('transaksi.detail', $item->peminjaman_id) }}" class="png-action"
                                        title="Lihat Detail Transaksi">
                                        <i class="fa-solid fa-eye"></i>
                                        Detail Transaksi
                                    </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="png-empty">
                                    <i class="fa-solid fa-box-open"></i>
                                    <strong>Belum Ada Data Pengembalian</strong>
                                    <div>
                                        Data transaksi pengembalian akan muncul di sini.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Footer --}}
            <div class="png-footer">
                <span>
                    Total data ditemukan: {{ $pengembalian->total() }} pengembalian
                </span>
                <span>LabCare &mdash; Data Pengembalian</span>
            </div>

            {{-- Pagination --}}
            @if ($pengembalian->hasPages())
                <div class="png-pagination">
                    {{ $pengembalian->links() }}
                </div>
            @endif

        </div>

    </div>

@endsection
