
@extends('layouts.dashboard')

@section('title', 'Ruang Laboratorium')
@section('heading', 'Ruang Laboratorium')
@section('hide-page-heading', true)

@section('content')

<style>
    .ruang-page {
        color: #292344;
    }

    .ruang-page * {
        box-sizing: border-box;
    }

    /* Banner */
    .ruang-banner {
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

    .ruang-banner h2 {
        font-size: 27px;
        font-weight: 750;
        margin: 0 0 8px;
    }

    .ruang-banner p {
        margin: 0;
        color: #eee7ff;
        font-size: 14px;
    }

    .ruang-banner-icon {
        font-size: 78px;
        color: white;
        opacity: .85;
        margin-right: 45px;
        transform: rotate(-7deg);
    }

    .ruang-btn-tambah {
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
        white-space: nowrap;
    }

    .ruang-btn-tambah:hover {
        color: #59349e;
        background: #f2ebff;
        transform: translateY(-2px);
    }

    /* Panel */
    .ruang-panel {
        background: white;
        border: 1px solid #eeeaf6;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 5px 20px #30205b08;
    }

    .ruang-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        padding: 22px;
    }

    .ruang-toolbar h3 {
        margin: 0 0 5px;
        font-size: 18px;
        font-weight: 700;
    }

    .ruang-toolbar p {
        margin: 0;
        font-size: 12px;
        color: #9290a5;
    }

    /* Notifikasi */
    .ruang-alert {
        padding: 13px 16px;
        margin-bottom: 15px;
        border-radius: 10px;
        font-size: 13px;
    }

    .ruang-alert.success {
        color: #18764e;
        background: #e8f8f0;
    }

    .ruang-alert.danger {
        color: #b83242;
        background: #fff0f0;
    }

    /* Tabel */
    .ruang-table-wrap {
        overflow-x: auto;
    }

    .ruang-table {
        width: 100%;
        min-width: 1000px;
        border-collapse: collapse;
    }

    .ruang-table thead {
        color: white;
        background: #56349b;
    }

    .ruang-table th {
        padding: 15px 13px;
        font-size: 12px;
        font-weight: 650;
        text-align: left;
        white-space: nowrap;
    }

    .ruang-table td {
        padding: 14px 13px;
        border-bottom: 1px solid #f0edf6;
        font-size: 12px;
        vertical-align: middle;
    }

    .ruang-table tbody tr:hover {
        background: #faf8ff;
    }

    .ruang-table tbody tr:last-child td {
        border-bottom: none;
    }

    .ruang-number {
        color: #77718b;
        font-weight: 600;
    }

    .ruang-code {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 7px;
        color: #6744a7;
        background: #f0eaff;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .ruang-name {
        color: #30254b;
        font-weight: 650;
    }

    .ruang-muted {
        color: #746c88;
        line-height: 1.6;
    }

    .ruang-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 7px;
        color: #6744a7;
        background: #f0eaff;
        font-size: 11px;
        font-weight: 650;
        white-space: nowrap;
    }

    /* Tombol aksi */
    .ruang-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .ruang-action {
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

    .ruang-action.detail {
        color: #4f46e5;
        background: #eef2ff;
        border-color: #c7d2fe;
    }

    .ruang-action.edit {
        color: #047857;
        background: #ecfdf5;
        border-color: #a7f3d0;
    }

    .ruang-action.hapus {
        color: #dc2626;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .ruang-action:hover {
        transform: translateY(-1px);
        filter: brightness(.96);
    }

    .ruang-form-hapus {
        display: inline-flex;
        margin: 0;
    }

    /* Footer */
    .ruang-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding: 17px 22px;
        color: #817a93;
        font-size: 12px;
    }

    /* Pagination */
    .ruang-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding: 18px 22px;
        border-top: 1px solid #f0edf6;
    }

    .ruang-pagination nav {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .ruang-pagination nav > div:first-child {
        display: none;
    }

    .ruang-pagination nav > div:last-child {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .ruang-pagination span,
    .ruang-pagination a {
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

    .ruang-pagination a {
        color: #6744a7;
        background: #f5f1fc;
        border: 1px solid #e9e0f7;
        transition: .2s;
    }

    .ruang-pagination a:hover {
        color: white;
        background: #7048bd;
        border-color: #7048bd;
    }

    .ruang-pagination span[aria-current="page"] {
        color: white;
        background: #59349e;
        border: 1px solid #59349e;
    }

    .ruang-pagination span[aria-disabled="true"] {
        color: #aaa4b7;
        background: #f7f6f9;
        border: 1px solid #eeeaf2;
    }

    .ruang-pagination svg {
        width: 15px;
        height: 15px;
    }

    /* Data kosong */
    .ruang-empty {
        padding: 45px 15px !important;
        text-align: center;
        color: #9690a5;
    }

    .ruang-empty i {
        display: block;
        margin-bottom: 12px;
        color: #a58bd7;
        font-size: 35px;
    }

    @media(max-width: 600px) {
        .ruang-banner {
            padding: 23px;
        }

        .ruang-banner h2 {
            font-size: 22px;
        }

        .ruang-banner-icon {
            font-size: 48px;
            margin-right: 0;
        }

        .ruang-action {
            padding: 0 7px;
            font-size: 10px;
        }

        .ruang-pagination {
            justify-content: center;
        }

        .ruang-pagination nav {
            flex-wrap: wrap;
            justify-content: center;
        }
    }
</style>

<div class="ruang-page">

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="ruang-alert success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="ruang-alert danger">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin:8px 0 0 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Banner --}}
    <div class="ruang-banner">
        <div>
            <h2>
                <i class="fa-solid fa-building"></i>
                &nbsp; Ruang Laboratorium
            </h2>

            <p>
                Kelola informasi ruang, kelas, dan lokasi laboratorium LabCare.
            </p>
        </div>

        <div style="display:flex; align-items:center; gap:25px;">
            <a href="{{ route('ruang-laboratorium.create') }}" class="ruang-btn-tambah">
                <i class="fa-solid fa-plus"></i>
                Tambah Ruang
            </a>

            <div class="ruang-banner-icon">
                <i class="fa-solid fa-flask"></i>
            </div>
        </div>
    </div>

    {{-- Panel daftar --}}
    <div class="ruang-panel">

        <div class="ruang-toolbar">
            <div>
                <h3>Daftar Ruang Laboratorium</h3>
                <p>
                    Informasi ruang dan lokasi laboratorium yang terdaftar di LabCare
                </p>
            </div>
        </div>

        {{-- Tabel --}}
        <div class="ruang-table-wrap">
            <table class="ruang-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Ruang</th>
                        <th>Nama Laboratorium</th>
                        <th>Kelas</th>
                        <th>Lokasi</th>
                        <th>Jumlah Alat</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($ruangLaboratorium as $ruang)
                        <tr>
                            <td class="ruang-number">
                                {{ $ruangLaboratorium->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <span class="ruang-code">
                                    {{ $ruang->kode_ruang }}
                                </span>
                            </td>

                            <td>
                                <span class="ruang-name">
                                    {{ $ruang->nama_ruang }}
                                </span>
                            </td>

                            <td class="ruang-muted">
                                {{ $ruang->kelas ?? '-' }}
                            </td>

                            <td class="ruang-muted">
                                {{ $ruang->lokasi ?? '-' }}
                            </td>

                            <td>
                                <span class="ruang-badge">
                                    <i class="fa-solid fa-box"></i>
                                    {{ $ruang->alat_count ?? 0 }} alat
                                </span>
                            </td>

                            <td>
                                <div class="ruang-actions">

                                    <a href="{{ route('ruang-laboratorium.show', $ruang->id) }}"
                                        class="ruang-action detail">
                                        <i class="fa-solid fa-eye"></i>
                                        Detail
                                    </a>

                                    <a href="{{ route('ruang-laboratorium.edit', $ruang->id) }}"
                                        class="ruang-action edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        Edit
                                    </a>

                                    <form action="{{ route('ruang-laboratorium.destroy', $ruang->id) }}"
                                        method="POST"
                                        class="ruang-form-hapus"
                                        onsubmit="return confirm('Yakin ingin menghapus ruang laboratorium ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="ruang-action hapus">
                                            <i class="fa-solid fa-trash-can"></i>
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="ruang-empty">
                                <i class="fa-solid fa-building"></i>
                                <strong>Belum ada data ruang laboratorium</strong>
                                <div>
                                    Tambahkan ruang untuk mulai mengelola laboratorium.
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Footer --}}
        <div class="ruang-footer">
            <span>
                Total data ditemukan: {{ $ruangLaboratorium->total() }} ruang
            </span>

            <span>LabCare &mdash; Data Ruang Laboratorium</span>
        </div>

        {{-- Pagination --}}
        @if ($ruangLaboratorium->hasPages())
            <div class="ruang-pagination">

                <div style="font-size:12px; color:#817a93;">
                    Showing
                    <strong style="color:#59349e;">
                        {{ $ruangLaboratorium->firstItem() }}
                    </strong>
                    to
                    <strong style="color:#59349e;">
                        {{ $ruangLaboratorium->lastItem() }}
                    </strong>
                    of
                    <strong style="color:#59349e;">
                        {{ $ruangLaboratorium->total() }}
                    </strong>
                    results
                </div>

                {{ $ruangLaboratorium->onEachSide(1)->links() }}

            </div>
        @endif

    </div>

</div>

@endsection
