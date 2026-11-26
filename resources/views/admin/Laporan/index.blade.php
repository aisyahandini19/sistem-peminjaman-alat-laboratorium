@extends('layouts.dashboard')

@section('title', 'Laporan LabCare')
@section('heading', 'Laporan LabCare')
@section('hide-page-heading', true)

@section('content')
    <div class="laporan-page">
        <style>
            .laporan-page {
                color: #302849;
            }

            .laporan-page * {
                box-sizing: border-box;
            }

            .laporan-banner {
                background: linear-gradient(120deg, #6d45b5, #9874d5);
                color: white;
                padding: 25px;
                border-radius: 16px;
                margin-bottom: 22px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 20px;
            }

            .laporan-banner h2 {
                font-size: 23px;
                font-weight: 700;
                margin: 0 0 8px;
            }

            .laporan-banner p {
                margin: 0;
                font-size: 13px;
                opacity: .9;
            }

            .laporan-banner-icon {
                font-size: 55px;
                opacity: .9;
            }

            .laporan-stats {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 15px;
                margin-bottom: 22px;
            }

            .laporan-stat,
            .laporan-summary,
            .laporan-card {
                background: white;
                border: 1px solid #eee9f5;
                border-radius: 13px;
                box-shadow: 0 3px 12px rgba(45, 30, 75, .04);
            }

            .laporan-stat {
                padding: 17px;
            }

            .laporan-stat-icon {
                width: 38px;
                height: 38px;
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 19px;
                margin-bottom: 12px;
            }

            .laporan-stat h3 {
                font-size: 25px;
                margin: 0;
                font-weight: 700;
                color: #302849;
            }

            .laporan-stat p {
                font-size: 12px;
                color: #817b91;
                margin: 5px 0 0;
            }

            .stat-purple {
                background: #f0eaff;
                color: #7951c5;
            }

            .stat-blue {
                background: #e9f2ff;
                color: #4285cf;
            }

            .stat-green {
                background: #e5f8ef;
                color: #269b68;
            }

            .stat-orange {
                background: #fff1e2;
                color: #df913c;
            }

            .laporan-summary {
                padding: 20px;
                margin-bottom: 22px;
            }

            .laporan-section-title {
                font-size: 16px;
                font-weight: 700;
                margin: 0 0 17px;
            }

            .summary-grid {
                display: grid;
                grid-template-columns: repeat(6, minmax(0, 1fr));
                gap: 12px;
            }

            .summary-item {
                padding: 13px;
                background: #faf9fc;
                border-radius: 10px;
                border: 1px solid #f0edf5;
            }

            .summary-item span {
                display: block;
                font-size: 11px;
                color: #817b91;
                margin-bottom: 7px;
            }

            .summary-item strong {
                font-size: 19px;
                color: #302849;
            }

            .laporan-card {
                overflow: hidden;
            }

            .laporan-card-header {
                padding: 20px;
                border-bottom: 1px solid #eeeaf3;
            }

            .laporan-card-header h3 {
                margin: 0 0 5px;
                font-size: 17px;
                font-weight: 700;
            }

            .laporan-card-header p {
                margin: 0;
                font-size: 12px;
                color: #898397;
            }

            .laporan-filter {
                display: flex;
                flex-wrap: wrap;
                align-items: end;
                gap: 12px;
                margin-top: 18px;
            }

            .filter-group {
                flex: 1;
                min-width: 140px;
            }

            .filter-group label {
                display: block;
                font-size: 12px;
                font-weight: 600;
                margin-bottom: 7px;
                color: #554c69;
            }

            .filter-group input,
            .filter-group select {
                width: 100%;
                height: 39px;
                padding: 0 11px;
                border: 1px solid #e5e0ed;
                border-radius: 8px;
                font-size: 12px;
                color: #423952;
                background: white;
                outline: none;
            }

            .filter-group input:focus,
            .filter-group select:focus {
                border-color: #8962ca;
            }

            .btn-laporan {
                height: 39px;
                padding: 0 16px;
                border: 0;
                border-radius: 8px;
                font-size: 12px;
                font-weight: 600;
                cursor: pointer;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
                white-space: nowrap;
            }

            .btn-filter {
                background: #7650bd;
                color: white;
            }

            .btn-reset {
                background: #f0edf5;
                color: #5f5473;
            }

            .btn-print {
                background: #e7f6ed;
                color: #258653;
            }

            .laporan-table-wrap {
                width: 100%;
                overflow-x: auto;
            }

            .laporan-table {
                width: 100%;
                border-collapse: collapse;
                min-width: 1000px;
            }

            .laporan-table th {
                background: #f8f6fb;
                color: #665d78;
                font-size: 11px;
                font-weight: 700;
                text-align: left;
                padding: 14px 12px;
                white-space: nowrap;
            }

            .laporan-table td {
                padding: 14px 12px;
                border-bottom: 1px solid #f0edf5;
                font-size: 12px;
                vertical-align: top;
                color: #514960;
            }

            .laporan-table tbody tr:hover {
                background: #fcfbfe;
            }

            .mahasiswa-name {
                font-weight: 700;
                color: #352b4c;
                margin-bottom: 4px;
            }

            .mahasiswa-nim {
                color: #928ba0;
                font-size: 11px;
            }

            .alat-list {
                margin: 0;
                padding-left: 16px;
            }

            .alat-list li {
                margin-bottom: 4px;
            }

            .status-badge {
                display: inline-block;
                padding: 5px 9px;
                border-radius: 20px;
                font-size: 10px;
                font-weight: 700;
                white-space: nowrap;
            }

            .status-menunggu {
                background: #fff4df;
                color: #bd8124;
            }

            .status-disetujui {
                background: #e9f1ff;
                color: #4777bd;
            }

            .status-dipinjam {
                background: #f0eaff;
                color: #7951c5;
            }

            .status-selesai {
                background: #e5f8ed;
                color: #26945e;
            }

            .status-ditolak {
                background: #ffe9e9;
                color: #ce5353;
            }

            .status-belum {
                background: #f0edf4;
                color: #777084;
            }

            .laporan-empty {
                text-align: center;
                padding: 40px 15px !important;
                color: #91899e !important;
            }

            .laporan-pagination {
                padding: 17px 20px;
            }

            .laporan-pagination nav {
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
                gap: 12px;
            }

            .laporan-pagination p {
                font-size: 12px;
                color: #817b91;
            }

            .laporan-pagination svg {
                width: 16px;
                height: 16px;
            }

            @media(max-width:1000px) {
                .laporan-stats {
                    grid-template-columns: repeat(2, 1fr);
                }

                .summary-grid {
                    grid-template-columns: repeat(3, 1fr);
                }
            }

            @media(max-width:600px) {
                .laporan-banner {
                    padding: 20px;
                }

                .laporan-banner h2 {
                    font-size: 19px;
                }

                .laporan-banner-icon {
                    font-size: 38px;
                }

                .laporan-stats {
                    gap: 10px;
                }

                .laporan-stat {
                    padding: 13px;
                }

                .summary-grid {
                    grid-template-columns: 1fr 1fr;
                }

                .laporan-filter {
                    flex-direction: column;
                    align-items: stretch;
                }

                .filter-group {
                    width: 100%;
                }
            }
        </style>

        <div class="laporan-banner">
            <div>
                <h2>Rekap Laporan LabCare</h2>
                <p>Ringkasan aktivitas peminjaman dan pengembalian alat laboratorium.</p>
            </div>
            <div class="laporan-banner-icon"><i class="fas fa-chart-pie"></i></div>
        </div>

        <div class="laporan-stats">
            <div class="laporan-stat">
                <div class="laporan-stat-icon stat-purple"><i class="fas fa-clipboard-list"></i></div>
                <h3>{{ $totalPeminjaman }}</h3>
                <p>Total Peminjaman</p>
            </div>
            <div class="laporan-stat">
                <div class="laporan-stat-icon stat-blue"><i class="fas fa-hourglass-half"></i></div>
                <h3>{{ $totalDipinjam }}</h3>
                <p>Sedang Dipinjam</p>
            </div>
            <div class="laporan-stat">
                <div class="laporan-stat-icon stat-green"><i class="fas fa-check-circle"></i></div>
                <h3>{{ $totalSelesai }}</h3>
                <p>Peminjaman Selesai</p>
            </div>
            <div class="laporan-stat">
                <div class="laporan-stat-icon stat-orange"><i class="fas fa-undo-alt"></i></div>
                <h3>{{ $totalPengembalian }}</h3>
                <p>Total Pengajuan Pengembalian</p>
            </div>
        </div>

        <div class="laporan-summary">
            <h3 class="laporan-section-title">Ringkasan Status Transaksi</h3>
            <div class="summary-grid">
                <div class="summary-item"><span>Peminjaman Menunggu</span><strong>{{ $totalMenunggu }}</strong></div>
                <div class="summary-item"><span>Disetujui</span><strong>{{ $totalDisetujui }}</strong></div>
                <div class="summary-item"><span>Sedang Dipinjam</span><strong>{{ $totalDipinjam }}</strong></div>
                <div class="summary-item"><span>Selesai</span><strong>{{ $totalSelesai }}</strong></div>
                <div class="summary-item"><span>Total Pengembalian</span><strong>{{ $totalPengembalian }}</strong></div>
                <div class="summary-item"><span>Pengembalian
                        Menunggu</span><strong>{{ $totalPengembalianMenunggu }}</strong></div>
            </div>
        </div>

        <div class="laporan-card">
            <div class="laporan-card-header">
                <h3>Riwayat Peminjaman dan Pengembalian</h3>
                <p>Data transaksi mahasiswa beserta informasi alat dan status pengembaliannya.</p>

                <form action="{{ route('laporan.index') }}" method="GET" class="laporan-filter">
                    <div class="filter-group">
                        <label for="cari">Cari Mahasiswa</label>
                        <input type="text" id="cari" name="cari" placeholder="Nama atau NIM..."
                            value="{{ request('cari') }}">
                    </div>
                    <div class="filter-group">
                        <label for="tanggal_mulai">Tanggal Mulai</label>
                        <input type="date" id="tanggal_mulai" name="tanggal_mulai"
                            value="{{ request('tanggal_mulai') }}">
                    </div>
                    <div class="filter-group">
                        <label for="tanggal_akhir">Tanggal Akhir</label>
                        <input type="date" id="tanggal_akhir" name="tanggal_akhir"
                            value="{{ request('tanggal_akhir') }}">
                    </div>
                    <div class="filter-group">
                        <label for="status">Status Peminjaman</label>
                        <select id="status" name="status">
                            <option value="">Semua Status</option>
                            @foreach (['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'dipinjam' => 'Dipinjam', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'] as $value => $label)
                                <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>
                                    {{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn-laporan btn-filter"><i class="fas fa-search"></i> Filter</button>
                    <a href="{{ route('laporan.index') }}" class="btn-laporan btn-reset">Reset</a>
                    <a href="{{ route('laporan.cetak', request()->query()) }}" target="_blank"
                        class="btn-laporan btn-print">
                        <i class="fas fa-print"></i> Cetak Laporan
                    </a>
                </form>
            </div>

            <div class="laporan-table-wrap">
                <table class="laporan-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Mahasiswa</th>
                            <th>Alat Dipinjam</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Tanggal Pinjam</th>
                            <th>Rencana Kembali</th>
                            <th>Status Peminjaman</th>
                            <th>Tanggal Pengembalian</th>
                            <th>Status Pengembalian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporan as $item)
                            <tr>
                                <td>{{ $laporan->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="mahasiswa-name">{{ $item->mahasiswa->nama ?? '-' }}</div>
                                    <div class="mahasiswa-nim">NIM: {{ $item->mahasiswa->nim ?? '-' }}</div>
                                </td>
                                <td>
                                    @if ($item->detailPeminjaman->count())
                                        <ul class="alat-list">
                                            @foreach ($item->detailPeminjaman as $detail)
                                                <li>{{ $detail->alat->nama_alat ?? 'Alat tidak ditemukan' }}
                                                    ({{ $detail->jumlah }})
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $item->tanggal_pengajuan ? \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') : '-' }}
                                </td>
                                <td>{{ $item->tanggal_pinjam ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') : '-' }}
                                </td>
                                <td>{{ $item->tanggal_rencana_kembali ? \Carbon\Carbon::parse($item->tanggal_rencana_kembali)->format('d/m/Y') : '-' }}
                                </td>
                                <td><span
                                        class="status-badge status-{{ $item->status }}">{{ ucfirst($item->status) }}</span>
                                </td>
                                <td>{{ $item->pengembalian?->tanggal_pengembalian ? \Carbon\Carbon::parse($item->pengembalian->tanggal_pengembalian)->format('d/m/Y') : '-' }}
                                </td>
                                <td>
                                    @if ($item->pengembalian)
                                        <span
                                            class="status-badge status-{{ $item->pengembalian->status }}">{{ ucfirst($item->pengembalian->status) }}</span>
                                    @else
                                        <span class="status-badge status-belum">Belum Ada</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="laporan-empty"><i class="fas fa-folder-open"
                                        style="font-size:30px;display:block;margin-bottom:10px;"></i>Belum ada data laporan
                                    yang ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($laporan->hasPages())
                <div class="laporan-pagination">{{ $laporan->links() }}</div>
            @endif
        </div>
    </div>
@endsection
