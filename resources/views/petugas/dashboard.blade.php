@extends('layouts.dashboard')

@section('title', 'Dashboard Petugas')
@section('heading', 'Dashboard Petugas')

@section('content')

    {{-- Sambutan Petugas --}}
    <section class="welcome">
        <h2>Halo, {{ auth()->user()->name }}! 👋</h2>
        <p class="muted">
            Selamat datang di Dashboard Petugas LabCare.
            Kelola proses peminjaman dan pengembalian alat laboratorium.
        </p>
    </section>

    {{-- Statistik Petugas --}}
    <section class="stats">

        <div class="card">
            <div class="stat-label">Pengajuan Peminjaman</div>
            <div class="stat-number blue">—</div>
            <div class="muted">Menunggu pemeriksaan</div>
        </div>

        <div class="card">
            <div class="stat-label">Alat Sedang Dipinjam</div>
            <div class="stat-number purple">—</div>
            <div class="muted">Transaksi masih aktif</div>
        </div>

        <div class="card">
            <div class="stat-label">Pengembalian</div>
            <div class="stat-number green">—</div>
            <div class="muted">Menunggu proses pengembalian</div>
        </div>

        <div class="card">
            <div class="stat-label">Pemeriksaan Kondisi</div>
            <div class="stat-number orange">—</div>
            <div class="muted">Kondisi alat perlu diperiksa</div>
        </div>

    </section>

    {{-- Konten Dashboard --}}
    <section class="content-grid">

        <div class="card">
            <h2>Tugas Operasional</h2>

            <div class="quick-links">

                <a class="quick-link" href="{{ route('peminjaman.index') }}">
                    <strong>⇄ Peminjaman</strong>
                    <span>Periksa dan proses pengajuan mahasiswa</span>
                </a>

                <a class="quick-link" href="{{ route('pengembalian.index') }}">
                    <strong>↩ Pengembalian</strong>
                    <span>Catat dan periksa alat yang dikembalikan</span>
                </a>

                <a class="quick-link" href="{{ route('alat.index') }}">
                    <strong>▤ Data Alat</strong>
                    <span>Periksa stok dan kondisi alat laboratorium</span>
                </a>

                <a class="quick-link" href="{{ url('/ruang-laboratorium') }}">
                    <strong>▣ Ruang Laboratorium</strong>
                    <span>Lihat lokasi penyimpanan alat</span>
                </a>

            </div>
        </div>

        <div class="card">
            <h2>Pengingat Petugas</h2>

            <div class="quick-link">
                <strong>1. Sebelum alat dipinjam</strong>
                <span>
                    Pastikan identitas peminjam, jumlah alat,
                    dan kondisi awal sudah diperiksa.
                </span>
            </div>

            <div class="quick-link" style="margin-top:12px">
                <strong>2. Saat pengembalian</strong>
                <span>
                    Periksa jumlah unit, kondisi alat,
                    dan dokumentasi foto.
                </span>
            </div>

            <div class="quick-link" style="margin-top:12px">
                <strong>3. Jika terdapat kerusakan</strong>
                <span>
                    Catat kondisi alat dan perbarui statusnya
                    sesuai hasil pemeriksaan.
                </span>
            </div>

        </div>

    </section>

    {{-- Aktivitas Transaksi --}}
    <div class="card" style="margin-top:18px">

        <h2>Aktivitas Peminjaman dan Pengembalian</h2>

        <p class="muted">
            Informasi aktivitas transaksi terbaru akan ditampilkan
            setelah data peminjaman dan pengembalian dihubungkan
            dengan Dashboard Petugas.
        </p>

        <div class="note">
            Statistik dan aktivitas transaksi akan dihubungkan
            ke database pada tahap pengembangan berikutnya.
        </div>

    </div>

@endsection
