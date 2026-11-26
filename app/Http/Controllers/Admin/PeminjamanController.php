<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    // Menampilkan daftar peminjaman
    public function index(Request $request)
    {
        $user = Auth::user();

        abort_unless(
            $user && in_array($user->role, ['admin', 'petugas'], true),
            403
        );

        $query = Peminjaman::with([
            'mahasiswa',
            'petugas',
            'detailPeminjaman.alat'
        ])->latest();

        // Pencarian berdasarkan NIM atau nama mahasiswa
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->whereHas('mahasiswa', function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                  ->orWhere('nim', 'like', "%{$cari}%");
            });
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $peminjaman = $query->paginate(10)->withQueryString();

        // Statistik peminjaman
        $totalPeminjaman = Peminjaman::count();
        $menunggu = Peminjaman::where('status', 'menunggu')->count();
        $disetujui = Peminjaman::where('status', 'disetujui')->count();
        $ditolak = Peminjaman::where('status', 'ditolak')->count();

        return view('admin.peminjaman.index', compact(
            'peminjaman',
            'totalPeminjaman',
            'menunggu',
            'disetujui',
            'ditolak'
        ));
    }

    // Menampilkan detail peminjaman
    public function show($id)
    {
        $user = Auth::user();

        abort_unless(
            $user && in_array($user->role, ['admin', 'petugas'], true),
            403
        );

        $peminjaman = Peminjaman::with([
            'mahasiswa',
            'petugas',
            'detailPeminjaman.alat'
        ])->findOrFail($id);

        return view('admin.peminjaman.detail', compact('peminjaman'));
    }

    // Menyetujui pengajuan peminjaman
    public function setujui($id)
    {
        $user = Auth::user();

        abort_unless(
            $user && in_array($user->role, ['admin', 'petugas'], true),
            403
        );

        $peminjaman = Peminjaman::findOrFail($id);

        // Hanya pengajuan yang masih menunggu bisa disetujui
        if ($peminjaman->status !== 'menunggu') {
            return back()->with(
                'error',
                'Pengajuan ini tidak dapat disetujui karena statusnya sudah berubah.'
            );
        }

        $peminjaman->update([
            'status' => 'disetujui',
        ]);

        return back()->with(
            'success',
            'Pengajuan peminjaman berhasil disetujui.'
        );
    }

    // Menolak pengajuan peminjaman
    public function tolak($id)
    {
        $user = Auth::user();

        abort_unless(
            $user && in_array($user->role, ['admin', 'petugas'], true),
            403
        );

        $peminjaman = Peminjaman::findOrFail($id);

        // Hanya pengajuan yang masih menunggu bisa ditolak
        if ($peminjaman->status !== 'menunggu') {
            return back()->with(
                'error',
                'Pengajuan ini tidak dapat ditolak karena statusnya sudah berubah.'
            );
        }

        $peminjaman->update([
            'status' => 'ditolak',
        ]);

        return back()->with(
            'success',
            'Pengajuan peminjaman berhasil ditolak.'
        );
    }

    // Menandai peminjaman setelah alat diserahkan kepada mahasiswa
    public function tandaiDipinjam($id)
    {
        $user = Auth::user();

        abort_unless(
            $user && in_array($user->role, ['admin', 'petugas'], true),
            403
        );

        $peminjaman = Peminjaman::findOrFail($id);

        // Hanya peminjaman yang sudah disetujui bisa ditandai dipinjam
        if ($peminjaman->status !== 'disetujui') {
            return back()->with(
                'error',
                'Peminjaman harus disetujui terlebih dahulu sebelum ditandai dipinjam.'
            );
        }

        $peminjaman->update([
            'status' => 'dipinjam',
        ]);

        return back()->with(
            'success',
            'Status peminjaman berhasil diubah menjadi dipinjam.'
        );
    }
}
