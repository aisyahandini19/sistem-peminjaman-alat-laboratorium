<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Menampilkan rekap laporan peminjaman dan pengembalian.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        // Hanya admin dan petugas yang boleh mengakses laporan.
        abort_unless(
            $user && in_array($user->role, ['admin', 'petugas'], true),
            403
        );

        // Query dasar laporan.
        $query = Peminjaman::with([
            'mahasiswa',
            'petugas',
            'detailPeminjaman.alat',
            'pengembalian.petugas',
            'pengembalian.detailPengembalian.detailPeminjaman.alat',
        ]);

        // Filter tanggal mulai.
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'tanggal_pengajuan',
                '>=',
                $request->tanggal_mulai
            );
        }

        // Filter tanggal akhir.
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate(
                'tanggal_pengajuan',
                '<=',
                $request->tanggal_akhir
            );
        }

        // Filter status peminjaman.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pencarian nama atau NIM mahasiswa.
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->whereHas('mahasiswa', function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                    ->orWhere('nim', 'like', "%{$cari}%");
            });
        }

        // Data laporan menggunakan pagination.
        $laporan = $query
            ->latest('tanggal_pengajuan')
            ->paginate(10)
            ->withQueryString();

        // Ringkasan seluruh transaksi.
        $totalPeminjaman = Peminjaman::count();

        $totalMenunggu = Peminjaman::where(
            'status',
            'menunggu'
        )->count();

        $totalDisetujui = Peminjaman::where(
            'status',
            'disetujui'
        )->count();

        $totalDipinjam = Peminjaman::where(
            'status',
            'dipinjam'
        )->count();

        $totalSelesai = Peminjaman::where(
            'status',
            'selesai'
        )->count();

        $totalPengembalian = Pengembalian::count();

        $totalPengembalianMenunggu = Pengembalian::where(
            'status',
            'menunggu'
        )->count();

        return view('admin.laporan.index', compact(
            'laporan',
            'totalPeminjaman',
            'totalMenunggu',
            'totalDisetujui',
            'totalDipinjam',
            'totalSelesai',
            'totalPengembalian',
            'totalPengembalianMenunggu'
        ));
    }

    /**
     * Menampilkan dokumen laporan resmi untuk dicetak.
     */
    public function cetak(Request $request)
    {
        $user = auth()->user();

        // Hanya admin dan petugas yang boleh mencetak laporan.
        abort_unless(
            $user && in_array($user->role, ['admin', 'petugas'], true),
            403
        );

        // Query laporan dengan relasi yang dibutuhkan.
        $query = Peminjaman::with([
            'mahasiswa',
            'petugas',
            'detailPeminjaman.alat',
            'pengembalian.petugas',
            'pengembalian.detailPengembalian.detailPeminjaman.alat',
        ]);

        // Filter tanggal mulai.
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'tanggal_pengajuan',
                '>=',
                $request->tanggal_mulai
            );
        }

        // Filter tanggal akhir.
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate(
                'tanggal_pengajuan',
                '<=',
                $request->tanggal_akhir
            );
        }

        // Filter status peminjaman.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pencarian nama atau NIM mahasiswa.
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->whereHas('mahasiswa', function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                    ->orWhere('nim', 'like', "%{$cari}%");
            });
        }

        // Ambil semua data sesuai filter tanpa pagination.
        $laporan = $query
            ->latest('tanggal_pengajuan')
            ->get();

        // Ringkasan seluruh transaksi.
        $totalPeminjaman = Peminjaman::count();

        $totalMenunggu = Peminjaman::where(
            'status',
            'menunggu'
        )->count();

        $totalDisetujui = Peminjaman::where(
            'status',
            'disetujui'
        )->count();

        $totalDipinjam = Peminjaman::where(
            'status',
            'dipinjam'
        )->count();

        $totalSelesai = Peminjaman::where(
            'status',
            'selesai'
        )->count();

        $totalPengembalian = Pengembalian::count();

        return view('admin.laporan.cetak', [
            'laporan' => $laporan,
            'totalPeminjaman' => $totalPeminjaman,
            'totalMenunggu' => $totalMenunggu,
            'totalDisetujui' => $totalDisetujui,
            'totalDipinjam' => $totalDipinjam,
            'totalSelesai' => $totalSelesai,
            'totalPengembalian' => $totalPengembalian,
            'tanggalMulai' => $request->tanggal_mulai,
            'tanggalAkhir' => $request->tanggal_akhir,
            'status' => $request->status,
            'cari' => $request->cari,
        ]);
    }
}
