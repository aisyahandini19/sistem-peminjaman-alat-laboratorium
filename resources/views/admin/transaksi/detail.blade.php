@extends('layouts.dashboard')

@section('title', 'Detail Transaksi')

@section('content')

    <div class="container-fluid">

        <style>
            .transaksi-banner {
                background: linear-gradient(135deg, #6d28d9, #a78bfa);
                border-radius: 18px;
                padding: 28px;
                color: white;
            }

            .transaksi-card {
                background: white;
                border-radius: 16px;
                padding: 22px;
                margin-bottom: 22px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, .04);
                border: 1px solid #eee;
            }

            .transaksi-title {
                font-weight: 700;
                color: #4c1d95;
                margin-bottom: 20px;
            }

            .info-label {
                color: #888;
                font-size: 13px;
                margin-bottom: 5px;
            }

            .info-value {
                color: #333;
                font-weight: 600;
                margin-bottom: 17px;
            }

            .table thead th {
                background: #f3e8ff;
                color: #6b21a8;
                font-size: 13px;
                padding: 14px;
                white-space: nowrap;
            }

            .table tbody td {
                padding: 14px;
                vertical-align: middle;
            }

            .foto-barang {
                width: 65px;
                height: 65px;
                object-fit: cover;
                border-radius: 10px;
                border: 1px solid #eee;
            }

            .section-number {
                background: #ede9fe;
                color: #6d28d9;
                width: 34px;
                height: 34px;
                border-radius: 10px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                margin-right: 8px;
            }

            .btn-kembali {
                background: #ede9fe;
                color: #6d28d9;
                border: none;
                border-radius: 10px;
                padding: 10px 18px;
                font-weight: 600;
                text-decoration: none;
            }

            .status-belum {
                background: #fff7ed;
                color: #c2410c;
                padding: 7px 12px;
                border-radius: 20px;
                font-size: 12px;
                font-weight: 600;
            }

            .status-selesai {
                background: #dcfce7;
                color: #15803d;
                padding: 7px 12px;
                border-radius: 20px;
                font-size: 12px;
                font-weight: 600;
            }
        </style>

        {{-- HEADER --}}
        <div class="transaksi-banner mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h3 class="fw-bold mb-2">Detail Transaksi</h3>
                    <p class="mb-0">
                        Informasi lengkap peminjaman dan pengembalian alat laboratorium.
                    </p>
                </div>

                <a href="{{ url()->previous() }}" class="btn btn-light rounded-3 px-4">
                    Kembali
                </a>
            </div>
        </div>

        {{-- INFORMASI MAHASISWA --}}
        <div class="transaksi-card">
            <h5 class="transaksi-title">Informasi Mahasiswa</h5>

            <div class="row">
                <div class="col-md-4">
                    <div class="info-label">Nama Mahasiswa</div>
                    <div class="info-value">
                        {{ $peminjaman->mahasiswa->nama ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-label">NIM</div>
                    <div class="info-value">
                        {{ $peminjaman->mahasiswa->nim ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-label">Program Studi</div>
                    <div class="info-value">
                        {{ $peminjaman->mahasiswa->prodi ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-label">Kelas</div>
                    <div class="info-value">
                        {{ $peminjaman->mahasiswa->kelas ?? '-' }}
                    </div>
                </div>
            </div>
        </div>

        {{-- INFORMASI PEMINJAMAN --}}
        <div class="transaksi-card">
            <h5 class="transaksi-title">
                <span class="section-number">1</span>
                Informasi Peminjaman
            </h5>

            <div class="row">
                <div class="col-md-4">
                    <div class="info-label">ID Peminjaman</div>
                    <div class="info-value">PMJ-{{ str_pad($peminjaman->id, 4, '0', STR_PAD_LEFT) }}</div>
                </div>

                <div class="col-md-4">
                    <div class="info-label">Tanggal Pengajuan</div>
                    <div class="info-value">
                        {{ $peminjaman->tanggal_pengajuan?->format('d/m/Y') ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-label">Tanggal Peminjaman</div>
                    <div class="info-value">
                        {{ $peminjaman->tanggal_pinjam?->format('d/m/Y') ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-label">Rencana Pengembalian</div>
                    <div class="info-value">
                        {{ $peminjaman->tanggal_rencana_kembali?->format('d/m/Y') ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-label">Petugas Peminjaman</div>
                    <div class="info-value">
                        {{ $peminjaman->petugas->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-label">Status Peminjaman</div>
                    <div class="info-value">
                        {{ ucfirst($peminjaman->status) }}
                    </div>
                </div>

                <div class="col-12">
                    <div class="info-label">Tujuan Peminjaman</div>
                    <div class="info-value">
                        {{ $peminjaman->tujuan ?? '-' }}
                    </div>
                </div>
            </div>
        </div>

        {{-- DETAIL BARANG DIPINJAM --}}
        <div class="transaksi-card">
            <h5 class="transaksi-title">
                <span class="section-number">2</span>
                Detail Barang Dipinjam
            </h5>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Alat</th>
                            <th>Jumlah</th>
                            <th>Kondisi Sebelum</th>
                            <th>Foto Kondisi</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($peminjaman->detailPeminjaman as $index => $detail)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <strong>
                                        {{ $detail->alat->nama_alat ?? '-' }}
                                    </strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ $detail->alat->kode_alat ?? '-' }}
                                    </small>
                                </td>

                                <td>{{ $detail->jumlah }}</td>

                                <td>{{ ucfirst($detail->kondisi_sebelum) }}</td>

                                <td>
                                    @if ($detail->foto_kondisi_sebelum)
                                        <a href="{{ asset('storage/' . $detail->foto_kondisi_sebelum) }}" target="_blank">
                                            <img src="{{ asset('storage/' . $detail->foto_kondisi_sebelum) }}"
                                                class="foto-barang" alt="Foto kondisi sebelum">
                                        </a>
                                    @else
                                        <span class="text-muted">Tidak ada foto</span>
                                    @endif
                                </td>

                                <td>{{ $detail->catatan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada detail barang peminjaman.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- INFORMASI PENGEMBALIAN --}}
        <div class="transaksi-card">
            <h5 class="transaksi-title">
                <span class="section-number">3</span>
                Informasi Pengembalian
            </h5>

            @if ($peminjaman->pengembalian)
                <div class="mb-3">
                    <span class="status-selesai">Sudah Dikembalikan</span>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="info-label">ID Pengembalian</div>
                        <div class="info-value">
                            PNG-{{ str_pad($peminjaman->pengembalian->id, 4, '0', STR_PAD_LEFT) }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="info-label">Tanggal Pengembalian</div>
                        <div class="info-value">
                            {{ $peminjaman->pengembalian->tanggal_pengembalian?->format('d/m/Y') ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="info-label">Petugas Penerima</div>
                        <div class="info-value">
                            {{ $peminjaman->pengembalian->petugas->name ?? '-' }}
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="info-label">Catatan Pengembalian</div>
                        <div class="info-value">
                            {{ $peminjaman->pengembalian->catatan ?? '-' }}
                        </div>
                    </div>
                </div>
            @else
                <div class="mb-3">
                    <span class="status-belum">Belum Dikembalikan</span>
                </div>

                <p class="text-muted mb-0">
                    Barang pada transaksi ini belum memiliki data pengembalian.
                </p>
            @endif
        </div>

        {{-- DETAIL BARANG DIKEMBALIKAN --}}
        @if ($peminjaman->pengembalian)

            <div class="transaksi-card">
                <h5 class="transaksi-title">
                    <span class="section-number">4</span>
                    Detail Barang Dikembalikan
                </h5>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Alat</th>
                                <th>Jumlah Dikembalikan</th>
                                <th>Kondisi Akhir</th>
                                <th>Foto Kondisi</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($peminjaman->pengembalian->detailPengembalian as $index => $detail)
                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        <strong>
                                            {{ $detail->detailPeminjaman->alat->nama_alat ?? '-' }}
                                        </strong>
                                        <br>
                                        <small class="text-muted">
                                            {{ $detail->detailPeminjaman->alat->kode_alat ?? '-' }}
                                        </small>
                                    </td>

                                    <td>{{ $detail->jumlah_dikembalikan }}</td>

                                    <td>{{ ucfirst($detail->kondisi) }}</td>

                                    <td>
                                        @if ($detail->foto_kondisi)
                                            <a href="{{ asset('storage/' . $detail->foto_kondisi) }}" target="_blank">
                                                <img src="{{ asset('storage/' . $detail->foto_kondisi) }}"
                                                    class="foto-barang" alt="Foto kondisi setelah dikembalikan">
                                            </a>
                                        @else
                                            <span class="text-muted">Tidak ada foto</span>
                                        @endif
                                    </td>

                                    <td>{{ $detail->catatan ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Belum ada detail barang yang dicatat saat pengembalian.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        @endif

    </div>

@endsection
