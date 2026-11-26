<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Alat;

class DashboardMahasiswaController extends Controller
{
    /**
     * Menampilkan Dashboard Mahasiswa
     */
    public function index(Request $request)
    {
        // Mengambil ID mahasiswa dari session
        $mahasiswaId = $request->session()->get('portal_mahasiswa_id');

        // Memeriksa apakah mahasiswa sudah login
        if (!$mahasiswaId) {
            return redirect()->route('portal.mahasiswa')
                ->with('error', 'Silakan masukkan NIM terlebih dahulu.');
        }

        // Mengambil data mahasiswa
        $mahasiswa = Mahasiswa::find($mahasiswaId);

        // Jika data mahasiswa tidak ditemukan
        if (!$mahasiswa) {
            $request->session()->forget('portal_mahasiswa_id');

            return redirect()->route('portal.mahasiswa')
                ->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        // Menghitung total peminjaman mahasiswa
        $totalPeminjaman = Peminjaman::where(
            'mahasiswa_id',
            $mahasiswa->id
        )->count();

        // Menghitung peminjaman yang masih aktif
        $peminjamanAktif = Peminjaman::where(
            'mahasiswa_id',
            $mahasiswa->id
        )->whereIn('status', ['disetujui', 'dipinjam'])->count();

        // Menghitung total pengembalian mahasiswa
        $totalPengembalian = Pengembalian::whereHas(
            'peminjaman',
            function ($query) use ($mahasiswa) {
                $query->where('mahasiswa_id', $mahasiswa->id);
            }
        )->count();

        // Menghitung total stok alat tersedia
        $alatTersedia = Alat::where('status', 'tersedia')
            ->sum('stok');

        // Mengirim data ke halaman dashboard
        return view('portal-mahasiswa.dashboard', compact(
            'mahasiswa',
            'totalPeminjaman',
            'peminjamanAktif',
            'totalPengembalian',
            'alatTersedia'
        ));
    }

    /**
     * Keluar dari Portal Mahasiswa
     */
    public function logout(Request $request)
    {
        // Menghapus session mahasiswa
        $request->session()->forget('portal_mahasiswa_id');

        // Memperbarui token keamanan session
        $request->session()->regenerateToken();

        // Kembali ke halaman input NIM
        return redirect()->route('portal.mahasiswa')
            ->with('success', 'Anda berhasil keluar dari Portal Mahasiswa.');
    }
}
