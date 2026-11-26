<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan LabCare</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 15mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: "Times New Roman", serif;
            color: #222;
            background: #fff;
            font-size: 12px;
            margin: 0;
        }

        .document {
            width: 100%;
            max-width: 1100px;
            margin: 20px auto;
            background: white;
        }

        .toolbar {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-bottom: 20px;
            font-family: Arial, sans-serif;
        }

        .toolbar button,
        .toolbar a {
            border: 0;
            border-radius: 6px;
            padding: 10px 16px;
            font-size: 12px;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-print {
            background: #6d45b5;
            color: white;
        }

        .btn-close {
            background: #eeeaf4;
            color: #443958;
        }

        .kop-surat {
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 18px;
            padding-bottom: 12px;
            border-bottom: 3px double #222;
        }

        .kop-logo {
            width: 85px;
            height: 85px;
            border: 1px solid #aaa;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            font-size: 10px;
            color: #777;
            flex-shrink: 0;
        }

        .kop-text {
            flex: 1;
        }

        .kop-text h2 {
            font-size: 17px;
            text-transform: uppercase;
            margin: 0 0 4px;
            letter-spacing: .5px;
        }

        .kop-text h3 {
            font-size: 15px;
            text-transform: uppercase;
            margin: 0 0 4px;
        }

        .kop-text p {
            margin: 3px 0;
            font-size: 11px;
        }

        .judul-laporan {
            text-align: center;
            margin: 22px 0 18px;
        }

        .judul-laporan h2 {
            font-size: 16px;
            text-transform: uppercase;
            text-decoration: underline;
            margin: 0 0 7px;
        }

        .judul-laporan p {
            margin: 0;
            font-size: 12px;
        }

        .informasi {
            margin-bottom: 15px;
            line-height: 1.6;
            font-size: 12px;
        }

        .tabel-laporan {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        .tabel-laporan th,
        .tabel-laporan td {
            border: 1px solid #444;
            padding: 7px 6px;
            vertical-align: top;
            text-align: left;
        }

        .tabel-laporan th {
            text-align: center;
            background: #eee;
            font-weight: bold;
        }

        .tabel-laporan td.center {
            text-align: center;
        }

        .tabel-laporan ul {
            margin: 0;
            padding-left: 14px;
        }

        .ringkasan {
            margin-top: 18px;
            line-height: 1.7;
        }

        .ringkasan h3 {
            font-size: 13px;
            margin: 0 0 6px;
            text-decoration: underline;
        }

        .penutup {
            display: flex;
            justify-content: flex-end;
            margin-top: 35px;
            page-break-inside: avoid;
        }

        .ttd {
            width: 240px;
            text-align: center;
            line-height: 1.5;
        }

        .ttd .ruang-ttd {
            height: 65px;
        }

        .ttd strong {
            text-decoration: underline;
        }

        .catatan {
            margin-top: 20px;
            font-size: 10px;
            color: #555;
            font-style: italic;
        }

        @media print {
            body {
                margin: 0;
            }

            .document {
                max-width: none;
                margin: 0;
            }

            .toolbar {
                display: none !important;
            }

            .tabel-laporan tr {
                page-break-inside: avoid;
            }
        }

        @media screen {
            body {
                background: #e9e6ef;
                padding: 20px;
            }

            .document {
                padding: 25px;
                box-shadow: 0 2px 15px rgba(0, 0, 0, .1);
            }
        }
    </style>
</head>

<body>
    <div class="document">

        <div class="toolbar">
            <button class="btn-print" onclick="window.print()">
                Cetak Dokumen
            </button>
            <button class="btn-close" onclick="window.close()">
                Tutup
            </button>
        </div>

        <div class="kop-surat">
            <div class="kop-logo">LOGO<br>POLITEKNIK</div>
            <div class="kop-text">
                <h2>Kementerian Pendidikan Tinggi, Sains, dan Teknologi</h2>
                <h2>Politeknik Negeri Lhokseumawe</h2>
                <h3>Jurusan Teknologi Informasi dan Komputer</h3>
                <p>Blang Mangat, Kota Lhokseumawe, Aceh</p>
                <p>Dokumen Laporan Sistem Informasi LabCare</p>
            </div>
        </div>

        <div class="judul-laporan">
            <h2>Laporan Rekapitulasi Peminjaman dan Pengembalian</h2>
            <p>Alat Laboratorium - LabCare</p>
        </div>

        <div class="informasi">
            <div>
                <strong>Periode Laporan:</strong>
                @if ($tanggalMulai || $tanggalAkhir)
                    {{ $tanggalMulai ? \Carbon\Carbon::parse($tanggalMulai)->format('d/m/Y') : 'Awal data' }}
                    s.d.
                    {{ $tanggalAkhir ? \Carbon\Carbon::parse($tanggalAkhir)->format('d/m/Y') : 'Tanggal sekarang' }}
                @else
                    Seluruh Periode
                @endif
            </div>
            <div><strong>Status Peminjaman:</strong> {{ $status ? ucfirst($status) : 'Semua Status' }}</div>
            <div><strong>Kata Pencarian:</strong> {{ $cari ?: 'Semua Mahasiswa' }}</div>
            <div><strong>Tanggal Dicetak:</strong> {{ now()->translatedFormat('d F Y') }}</div>
        </div>

        <table class="tabel-laporan">
            <thead>
                <tr>
                    <th style="width:35px;">No.</th>
                    <th>Nama Mahasiswa / NIM</th>
                    <th>Alat yang Dipinjam</th>
                    <th>Tgl. Pengajuan</th>
                    <th>Tgl. Pinjam</th>
                    <th>Rencana Kembali</th>
                    <th>Status Peminjaman</th>
                    <th>Tgl. Pengembalian</th>
                    <th>Status Pengembalian</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($laporan as $index => $item)
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $item->mahasiswa->nama ?? '-' }}</strong><br>
                            NIM: {{ $item->mahasiswa->nim ?? '-' }}
                        </td>
                        <td>
                            @if ($item->detailPeminjaman->count())
                                <ul>
                                    @foreach ($item->detailPeminjaman as $detail)
                                        <li>{{ $detail->alat->nama_alat ?? 'Alat tidak ditemukan' }}
                                            ({{ $detail->jumlah }})</li>
                                    @endforeach
                                </ul>
                            @else
                                -
                            @endif
                        </td>
                        <td class="center">
                            {{ $item->tanggal_pengajuan ? \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') : '-' }}
                        </td>
                        <td class="center">
                            {{ $item->tanggal_pinjam ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') : '-' }}
                        </td>
                        <td class="center">
                            {{ $item->tanggal_rencana_kembali ? \Carbon\Carbon::parse($item->tanggal_rencana_kembali)->format('d/m/Y') : '-' }}
                        </td>
                        <td class="center">{{ ucfirst($item->status) }}</td>
                        <td class="center">
                            {{ $item->pengembalian?->tanggal_pengembalian ? \Carbon\Carbon::parse($item->pengembalian->tanggal_pengembalian)->format('d/m/Y') : '-' }}
                        </td>
                        <td class="center">
                            {{ $item->pengembalian ? ucfirst($item->pengembalian->status) : 'Belum Ada' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="center">Tidak ada data transaksi untuk filter yang dipilih.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="ringkasan">
            <h3>Ringkasan Transaksi</h3>
            <div>Total data peminjaman dalam laporan: <strong>{{ $laporan->count() }} transaksi</strong></div>
            <div>Total peminjaman menunggu: {{ $totalMenunggu }}</div>
            <div>Total peminjaman disetujui: {{ $totalDisetujui }}</div>
            <div>Total peminjaman sedang dipinjam: {{ $totalDipinjam }}</div>
            <div>Total peminjaman selesai: {{ $totalSelesai }}</div>
            <div>Total pengajuan pengembalian: {{ $totalPengembalian }}</div>
        </div>

        <div class="penutup">
            <div class="ttd">
                Lhokseumawe, {{ now()->translatedFormat('d F Y') }}<br>
                Admin / Petugas LabCare
                <div class="ruang-ttd"></div>
                <strong>( ........................................ )</strong>
            </div>
        </div>

        <div class="catatan">
            Dokumen ini dibuat melalui Sistem Informasi LabCare sebagai rekapitulasi transaksi peminjaman dan
            pengembalian alat laboratorium.
        </div>

    </div>
</body>

</html>
