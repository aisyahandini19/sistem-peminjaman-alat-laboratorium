@extends('layouts.dashboard')

@section('title', 'Data Mahasiswa')
@section('heading', 'Data Mahasiswa')
@section('hide-page-heading', true)

@section('content')

    @php
        $daftarProdi = $mahasiswa->pluck('prodi')->unique()->sort();
        $daftarKelas = $mahasiswa->pluck('kelas')->unique()->sort();
    @endphp

    <style>
        .mahasiswa-page {
            color: #292344;
        }

        .mahasiswa-page * {
            box-sizing: border-box;
        }

        /* Banner */
        .mhs-banner {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 155px;
            padding: 28px 35px;
            margin-bottom: 22px;
            border-radius: 17px;
            color: white;
            background: linear-gradient(110deg, #513091, #7950d1, #ad8bf0);
        }

        .mhs-banner h2 {
            font-size: 27px;
            font-weight: 750;
            margin: 0 0 8px;
        }

        .mhs-banner p {
            margin: 0;
            color: #eee7ff;
            font-size: 14px;
        }

        .mhs-banner-icon {
            font-size: 90px;
            color: #ffffff;
            opacity: .85;
            margin-right: 45px;
            transform: rotate(-7deg);
        }

        /* Statistik kecil */
        .mhs-total {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 16px 19px;
            margin-bottom: 18px;
            background: white;
            border: 1px solid #eee8fa;
            border-radius: 13px;
            box-shadow: 0 4px 15px #40247708;
        }

        .mhs-total-icon {
            display: flex;
            width: 43px;
            height: 43px;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #f0e9ff;
            color: #7448c5;
            font-size: 19px;
        }

        .mhs-total strong {
            display: block;
            font-size: 20px;
            color: #513091;
        }

        .mhs-total span {
            color: #89849c;
            font-size: 12px;
        }

        /* Panel daftar */
        .mhs-panel {
            background: white;
            border: 1px solid #eeeaf6;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 5px 20px #30205b08;
        }

        .mhs-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 22px;
        }

        .mhs-toolbar h3 {
            margin: 0 0 5px;
            font-size: 18px;
            font-weight: 700;
        }

        .mhs-toolbar p {
            margin: 0;
            font-size: 12px;
            color: #9290a5;
        }

        .mhs-controls {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding: 0 22px 19px;
        }

        .mhs-search {
            position: relative;
            flex: 1;
            min-width: 210px;
        }

        .mhs-search i {
            position: absolute;
            top: 13px;
            left: 14px;
            color: #9184ad;
        }

        .mhs-search input,
        .mhs-select {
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

        .mhs-search input {
            padding-left: 39px;
        }

        .mhs-search input:focus,
        .mhs-select:focus {
            border-color: #8054d2;
            box-shadow: 0 0 0 3px #8054d21a;
        }

        .mhs-filter {
            width: 155px;
        }

        .mhs-btn-add {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 43px;
            padding: 0 18px;
            border-radius: 10px;
            color: white;
            background: #59349e;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s;
        }

        .mhs-btn-add:hover {
            color: white;
            background: #7048bd;
            transform: translateY(-1px);
        }

        /* Tabel */
        .mhs-table-wrap {
            overflow-x: auto;
        }

        .mhs-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        .mhs-table thead {
            background: #56349b;
            color: white;
        }

        .mhs-table th {
            padding: 15px 13px;
            font-size: 12px;
            font-weight: 650;
            text-align: left;
            white-space: nowrap;
        }

        .mhs-table td {
            padding: 13px;
            border-bottom: 1px solid #f0edf6;
            font-size: 12px;
            vertical-align: middle;
        }

        .mhs-table tbody tr:hover {
            background: #faf8ff;
        }

        .mhs-number {
            color: #77718b;
            font-weight: 600;
        }

        .mhs-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 39px;
            height: 39px;
            border-radius: 50%;
            color: #6339a8;
            background: #eee6ff;
            font-size: 15px;
            font-weight: 700;
        }

        .mhs-name {
            color: #30254b;
            font-weight: 650;
        }

        .mhs-nim {
            color: #746c88;
            font-weight: 600;
        }

        .mhs-prodi {
            color: #625b75;
        }

        .mhs-class {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 7px;
            color: #6744a7;
            background: #f0eaff;
            font-size: 11px;
            font-weight: 650;
        }

        .mhs-qr {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #23936c;
            font-size: 11px;
            font-weight: 600;
        }

        .mhs-qr.unavailable {
            color: #9691a2;
        }

        .mhs-actions {
            display: flex;
            gap: 6px;
        }

        .mhs-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 33px;
            height: 33px;
            border: 0;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 12px;
        }

        .mhs-action:hover {
            opacity: .83;
            color: white;
        }

        .mhs-view {
            background: #8051d5;
        }

        .mhs-edit {
            background: #f5a32c;
        }

        .mhs-delete {
            background: #e74b61;
        }

        .mhs-empty {
            padding: 45px 15px !important;
            text-align: center;
            color: #9690a5;
        }

        .mhs-empty i {
            display: block;
            margin-bottom: 12px;
            color: #a58bd7;
            font-size: 35px;
        }

        .mhs-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding: 17px 22px;
            color: #817a93;
            font-size: 12px;
        }

        .mhs-alert {
            padding: 13px 16px;
            margin-bottom: 15px;
            border-radius: 10px;
            font-size: 13px;
        }

        .mhs-alert.success {
            background: #e8f8f0;
            color: #18764e;
        }

        .mhs-alert.danger {
            background: #fff0f0;
            color: #b83242;
        }

        @media(max-width: 750px) {
            .mhs-banner {
                padding: 23px;
            }

            .mhs-banner h2 {
                font-size: 22px;
            }

            .mhs-banner-icon {
                font-size: 55px;
                margin-right: 5px;
            }

            .mhs-controls {
                align-items: stretch;
            }

            .mhs-search,
            .mhs-filter,
            .mhs-btn-add {
                width: 100%;
            }
        }
    </style>

    <div class="mahasiswa-page">

        {{-- Pesan berhasil --}}
        @if (session('success'))
            <div class="mhs-alert success">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- Pesan validasi --}}
        @if ($errors->any())
            <div class="mhs-alert danger">
                <strong>Periksa kembali data kamu:</strong>
                <ul style="margin:8px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Banner --}}
        <div class="mhs-banner">
            <div>
                <h2><i class="fa-solid fa-users"></i> &nbsp; Data Mahasiswa</h2>
                <p>Kelola data mahasiswa yang terdaftar di Laboratorium LabCare</p>
            </div>

            <div class="mhs-banner-icon">
                <i class="fa-solid fa-laptop-code"></i>
            </div>
        </div>

        {{-- Ringkasan --}}
        <div class="mhs-total">
            <div class="mhs-total-icon">
                <i class="fa-solid fa-user-graduate"></i>
            </div>
            <div>
                <strong>{{ $mahasiswa->count() }}</strong>
                <span>Total Mahasiswa Terdaftar</span>
            </div>
        </div>

        {{-- Panel data --}}
        <div class="mhs-panel">

            <div class="mhs-toolbar">
                <div>
                    <h3>Daftar Mahasiswa</h3>
                    <p>Informasi dan pengelolaan data mahasiswa LabCare</p>
                </div>

                <a href="{{ route('mahasiswa.create') }}" class="mhs-btn-add">
                    <i class="fa-solid fa-plus"></i>
                    Tambah Mahasiswa
                </a>
            </div>

            {{-- Pencarian dan filter --}}
            <div class="mhs-controls">

                <div class="mhs-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="cariMahasiswa" placeholder="Cari NIM atau nama mahasiswa...">
                </div>

                <div class="mhs-filter">
                    <select id="filterProdi" class="mhs-select">
                        <option value="">Semua Prodi</option>
                        @foreach ($daftarProdi as $prodi)
                            <option value="{{ $prodi }}">{{ $prodi }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mhs-filter">
                    <select id="filterKelas" class="mhs-select">
                        <option value="">Semua Kelas</option>
                        @foreach ($daftarKelas as $kelas)
                            <option value="{{ $kelas }}">{{ $kelas }}</option>
                        @endforeach
                    </select>
                </div>

            </div>

            {{-- Tabel --}}
            <div class="mhs-table-wrap">
                <table class="mhs-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Foto</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Program Studi</th>
                            <th>Kelas</th>
                            <th>QR Code</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="tabelMahasiswa">

                        @forelse ($mahasiswa as $item)
                            <tr class="baris-mahasiswa" data-nama="{{ strtolower($item->nama) }}"
                                data-nim="{{ strtolower($item->nim) }}" data-prodi="{{ $item->prodi }}"
                                data-kelas="{{ $item->kelas }}">

                                <td class="mhs-number">{{ $loop->iteration }}</td>

                                <td>
                                    <div class="mhs-avatar">
                                        {{ strtoupper(substr($item->nama, 0, 1)) }}
                                    </div>
                                </td>

                                <td class="mhs-nim">{{ $item->nim }}</td>

                                <td class="mhs-name">{{ $item->nama }}</td>

                                <td class="mhs-prodi">{{ $item->prodi }}</td>

                                <td>
                                    <span class="mhs-class">{{ $item->kelas }}</span>
                                </td>

                                <td>
                                    @if ($item->qr_token)
                                        <span class="mhs-qr">
                                            <i class="fa-solid fa-qrcode"></i>
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="mhs-qr unavailable">
                                            <i class="fa-solid fa-circle-minus"></i>
                                            Belum tersedia
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="mhs-actions">

                                        <a href="{{ route('mahasiswa.show', $item->id) }}" class="mhs-action mhs-view"
                                            title="Detail">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>

                                        <a href="{{ route('mahasiswa.edit', $item->id) }}" class="mhs-action mhs-edit"
                                            title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        <form action="{{ route('mahasiswa.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus mahasiswa ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="mhs-action mhs-delete" title="Hapus">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="mhs-empty">
                                    <i class="fa-solid fa-user-group"></i>
                                    <strong>Belum ada data mahasiswa</strong>
                                    <div>Silakan tambahkan mahasiswa terlebih dahulu.</div>
                                </td>
                            </tr>
                        @endforelse

                        <tr id="hasilKosong" style="display:none;">
                            <td colspan="8" class="mhs-empty">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                Tidak ada mahasiswa yang cocok dengan pencarian.
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <div class="mhs-footer">
                <span id="jumlahHasil">
                    Total mahasiswa: {{ $mahasiswa->count() }} orang
                </span>
                <span>LabCare &mdash; Data Mahasiswa</span>
            </div>

        </div>

    </div>

    {{-- Fungsi pencarian dan filter --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const cari = document.getElementById('cariMahasiswa');
            const filterProdi = document.getElementById('filterProdi');
            const filterKelas = document.getElementById('filterKelas');
            const baris = document.querySelectorAll('.baris-mahasiswa');
            const hasilKosong = document.getElementById('hasilKosong');
            const jumlahHasil = document.getElementById('jumlahHasil');

            function filterMahasiswa() {

                const kataKunci = cari.value.toLowerCase().trim();
                const prodi = filterProdi.value;
                const kelas = filterKelas.value;

                let jumlah = 0;

                baris.forEach(function(row) {

                    const nama = row.dataset.nama;
                    const nim = row.dataset.nim;
                    const dataProdi = row.dataset.prodi;
                    const dataKelas = row.dataset.kelas;

                    const cocokCari = nama.includes(kataKunci) || nim.includes(kataKunci);
                    const cocokProdi = prodi === '' || dataProdi === prodi;
                    const cocokKelas = kelas === '' || dataKelas === kelas;

                    const tampil = cocokCari && cocokProdi && cocokKelas;

                    row.style.display = tampil ? '' : 'none';

                    if (tampil) {
                        jumlah++;
                    }
                });

                hasilKosong.style.display = jumlah === 0 ? '' : 'none';

                jumlahHasil.textContent =
                    'Menampilkan ' + jumlah + ' dari ' + baris.length + ' mahasiswa';
            }

            cari.addEventListener('input', filterMahasiswa);
            filterProdi.addEventListener('change', filterMahasiswa);
            filterKelas.addEventListener('change', filterMahasiswa);

        });
    </script>

@endsection
