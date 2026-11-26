@extends('layouts.dashboard')

@section('title', 'Data Alat')
@section('heading', 'Data Alat Laboratorium')
@section('hide-page-heading', true)

@section('content')

    <style>
        .alat-page {
            color: #292344;
        }

        .alat-page * {
            box-sizing: border-box;
        }

        /* Banner */
        .alat-banner {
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

        .alat-banner h2 {
            font-size: 27px;
            font-weight: 750;
            margin: 0 0 8px;
        }

        .alat-banner p {
            margin: 0;
            color: #eee7ff;
            font-size: 14px;
        }

        .alat-banner-icon {
            font-size: 78px;
            color: white;
            opacity: .85;
            margin-right: 45px;
            transform: rotate(-7deg);
        }

        .alat-btn-tambah {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 17px;
            border-radius: 10px;
            background: white;
            color: #59349e;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: .2s;
        }

        .alat-btn-tambah:hover {
            color: #59349e;
            background: #f2ebff;
            transform: translateY(-2px);
        }

        /* Panel */
        .alat-panel {
            background: white;
            border: 1px solid #eeeaf6;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 5px 20px #30205b08;
        }

        .alat-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 22px;
        }

        .alat-toolbar h3 {
            margin: 0 0 5px;
            font-size: 18px;
            font-weight: 700;
        }

        .alat-toolbar p {
            margin: 0;
            font-size: 12px;
            color: #9290a5;
        }

        /* Notifikasi */
        .alat-alert {
            padding: 13px 16px;
            margin-bottom: 15px;
            border-radius: 10px;
            font-size: 13px;
        }

        .alat-alert.success {
            color: #18764e;
            background: #e8f8f0;
        }

        .alat-alert.danger {
            color: #b83242;
            background: #fff0f0;
        }

        /* Tabel */
        .alat-table-wrap {
            overflow-x: auto;
        }

        .alat-table {
            width: 100%;
            min-width: 1150px;
            border-collapse: collapse;
        }

        .alat-table thead {
            color: white;
            background: #56349b;
        }

        .alat-table th {
            padding: 15px 13px;
            font-size: 12px;
            font-weight: 650;
            text-align: left;
            white-space: nowrap;
        }

        .alat-table td {
            padding: 13px;
            border-bottom: 1px solid #f0edf6;
            font-size: 12px;
            vertical-align: middle;
        }

        .alat-table tbody tr:hover {
            background: #faf8ff;
        }

        .alat-number {
            color: #77718b;
            font-weight: 600;
        }

        .alat-code {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 7px;
            color: #6744a7;
            background: #f0eaff;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .alat-name {
            color: #30254b;
            font-weight: 650;
        }

        .alat-description {
            max-width: 220px;
            color: #746c88;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .alat-foto {
            width: 58px;
            height: 48px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #eee8f5;
        }

        .alat-no-foto {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 48px;
            border-radius: 8px;
            background: #f2edfc;
            color: #896db9;
            font-size: 21px;
        }

        .alat-stock {
            color: #6744a7;
            font-weight: 750;
        }

        /* Badge */
        .alat-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 650;
            white-space: nowrap;
        }

        .alat-badge.baik {
            color: #18845c;
            background: #e3f8ed;
        }

        .alat-badge.rusak {
            color: #c43d50;
            background: #ffeaed;
        }

        .alat-badge.perbaikan {
            color: #b7791f;
            background: #fff3d9;
        }

        .alat-badge.status {
            color: #6744a7;
            background: #f0eaff;
        }

        /* Tombol aksi */
        .alat-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .alat-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            min-height: 32px;
            padding: 0 10px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 650;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
            transition: .2s;
        }

        .alat-action.detail {
            color: #4f46e5;
            background: #eef2ff;
            border-color: #c7d2fe;
        }

        .alat-action.edit {
            color: #047857;
            background: #ecfdf5;
            border-color: #a7f3d0;
        }

        .alat-action.hapus {
            color: #dc2626;
            background: #fef2f2;
            border-color: #fecaca;
        }

        .alat-action:hover {
            transform: translateY(-1px);
            filter: brightness(.96);
        }

        .alat-form-hapus {
            display: inline-flex;
            margin: 0;
        }

        /* Footer */
        .alat-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding: 17px 22px;
            color: #817a93;
            font-size: 12px;
        }

        .alat-pagination {
            padding: 15px 22px;
        }

        .alat-empty {
            padding: 45px 15px !important;
            text-align: center;
            color: #9690a5;
        }

        .alat-empty i {
            display: block;
            margin-bottom: 12px;
            color: #a58bd7;
            font-size: 35px;
        }

        @media(max-width: 600px) {
            .alat-banner {
                padding: 23px;
            }

            .alat-banner h2 {
                font-size: 22px;
            }

            .alat-banner-icon {
                font-size: 48px;
                margin-right: 0;
            }

            .alat-actions {
                gap: 4px;
            }

            .alat-action {
                padding: 0 7px;
                font-size: 10px;
            }
        }

        /* Pagination modern LabCare */
        .alat-pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 18px 22px;
            border-top: 1px solid #f0edf6;
        }

        .alat-pagination nav {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .alat-pagination nav>div:first-child {
            display: none;
        }

        .alat-pagination nav>div:last-child {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .alat-pagination span,
        .alat-pagination a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 35px;
            height: 35px;
            padding: 0 11px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }

        .alat-pagination a {
            color: #6744a7;
            background: #f5f1fc;
            border: 1px solid #e9e0f7;
            transition: .2s;
        }

        .alat-pagination a:hover {
            color: white;
            background: #7048bd;
            border-color: #7048bd;
        }

        .alat-pagination span[aria-current="page"] {
            color: white;
            background: #59349e;
            border: 1px solid #59349e;
        }

        .alat-pagination span[aria-disabled="true"] {
            color: #aaa4b7;
            background: #f7f6f9;
            border: 1px solid #eeeaf2;
        }

        .alat-pagination svg {
            width: 15px;
            height: 15px;
        }

        @media(max-width: 600px) {
            .alat-pagination {
                justify-content: center;
            }

            .alat-pagination nav {
                flex-wrap: wrap;
                justify-content: center;
            }
        }
    </style>

    <div class="alat-page">

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="alat-alert success">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alat-alert danger">
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin:8px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Banner --}}
        <div class="alat-banner">
            <div>
                <h2>
                    <i class="fa-solid fa-boxes-stacked"></i>
                    &nbsp; Data Alat Laboratorium
                </h2>

                <p>
                    Kelola inventaris, stok, foto, dan kondisi peralatan laboratorium LabCare.
                </p>
            </div>

            <div style="display:flex; align-items:center; gap:25px;">
                <a href="{{ route('alat.create') }}" class="alat-btn-tambah">
                    <i class="fa-solid fa-plus"></i>
                    Tambah Alat
                </a>

                <div class="alat-banner-icon">
                    <i class="fa-solid fa-computer"></i>
                </div>
            </div>
        </div>

        {{-- Panel daftar --}}
        <div class="alat-panel">

            <div class="alat-toolbar">
                <div>
                    <h3>Daftar Inventaris Alat</h3>
                    <p>Informasi lengkap peralatan laboratorium yang terdaftar di LabCare</p>
                </div>
            </div>

            {{-- Tabel --}}
            <div class="alat-table-wrap">
                <table class="alat-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Foto</th>
                            <th>Kode Alat</th>
                            <th>Nama Alat</th>
                            <th>Deskripsi</th>
                            <th>Stok</th>
                            <th>Kondisi</th>
                            <th>Status</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($alat as $item)
                            @php
                                $kondisi = strtolower($item->kondisi ?? '');

                                $kondisiClass = match (true) {
                                    str_contains($kondisi, 'baik') => 'baik',
                                    str_contains($kondisi, 'rusak') => 'rusak',
                                    str_contains($kondisi, 'perbaikan') => 'perbaikan',
                                    default => 'status',
                                };
                            @endphp

                            <tr>
                                <td class="alat-number">
                                    {{ $alat->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    @if ($item->foto)
                                        <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto {{ $item->nama_alat }}"
                                            class="alat-foto">
                                    @else
                                        <div class="alat-no-foto">
                                            <i class="fa-solid fa-box"></i>
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <span class="alat-code">
                                        {{ $item->kode_alat }}
                                    </span>
                                </td>

                                <td>
                                    <span class="alat-name">
                                        {{ $item->nama_alat }}
                                    </span>
                                </td>

                                <td>
                                    <div class="alat-description">
                                        {{ $item->deskripsi ?: 'Belum ada deskripsi' }}
                                    </div>
                                </td>

                                <td>
                                    <span class="alat-stock">
                                        {{ $item->stok }} unit
                                    </span>
                                </td>

                                <td>
                                    <span class="alat-badge {{ $kondisiClass }}">
                                        {{ ucfirst($item->kondisi ?? '-') }}
                                    </span>
                                </td>

                                <td>
                                    <span class="alat-badge status">
                                        {{ ucfirst($item->status ?? '-') }}
                                    </span>
                                </td>

                                <td>
                                    <div class="alat-actions">

                                        <a href="{{ route('alat.show', $item->id) }}" class="alat-action detail">
                                            <i class="fa-solid fa-eye"></i>
                                            Detail
                                        </a>

                                        <a href="{{ route('alat.edit', $item->id) }}" class="alat-action edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                            Edit
                                        </a>

                                        <form action="{{ route('alat.destroy', $item->id) }}" method="POST"
                                            class="alat-form-hapus"
                                            onsubmit="return confirm('Yakin ingin menghapus alat ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="alat-action hapus">
                                                <i class="fa-solid fa-trash-can"></i>
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="alat-empty">
                                    <i class="fa-solid fa-box-open"></i>
                                    <strong>Belum ada data alat</strong>
                                    <div>Tambahkan alat untuk mulai mengisi inventaris laboratorium.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Footer --}}
            <div class="alat-footer">
                <span>
                    Total data ditemukan: {{ $alat->total() }} alat
                </span>

                <span>LabCare &mdash; Data Inventaris</span>
            </div>

            {{-- Pagination --}}
            @if ($alat->hasPages())
                <div class="alat-pagination">
                    <div style="font-size:12px; color:#817a93;">
                        Showing
                        <strong style="color:#59349e;">{{ $alat->firstItem() }}</strong>
                        to
                        <strong style="color:#59349e;">{{ $alat->lastItem() }}</strong>
                        of
                        <strong style="color:#59349e;">{{ $alat->total() }}</strong>
                        results
                    </div>

                    {{ $alat->onEachSide(1)->links() }}
                </div>
            @endif

        </div>

    </div>

@endsection
