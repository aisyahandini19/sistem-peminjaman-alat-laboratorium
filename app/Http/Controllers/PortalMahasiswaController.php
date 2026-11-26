<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Peminjaman;

class PortalMahasiswaController extends Controller
{
    // Menampilkan halaman login Portal Mahasiswa
    public function index()
    {
        return view('portal-mahasiswa.index');
    }

    // Memeriksa NIM mahasiswa
    public function login(Request $request)
    {
        $request->validate([
            'nim' => 'required|string',
        ], [
            'nim.required' => 'NIM wajib diisi.',
        ]);

        // Mencari mahasiswa berdasarkan NIM
        $mahasiswa = Mahasiswa::where('nim', $request->nim)->first();

        // Jika NIM tidak ditemukan
        if (!$mahasiswa) {
            return back()
                ->withInput()
                ->with('error', 'NIM tidak ditemukan. Periksa kembali NIM kamu.');
        }

        // Simpan identitas mahasiswa ke session
        $request->session()->put('portal_mahasiswa_id', $mahasiswa->id);

        // Masuk ke dashboard mahasiswa
        return redirect()->route('portal.mahasiswa.dashboard');
    }

    // Menampilkan riwayat transaksi mahasiswa
    public function riwayat(Request $request)
    {
        // Mengambil ID mahasiswa dari session
        $mahasiswaId = $request->session()->get('portal_mahasiswa_id');

        // Memastikan mahasiswa sudah masuk
        if (!$mahasiswaId) {
            return redirect()->route('portal.mahasiswa')
                ->with('error', 'Silakan masukkan NIM terlebih dahulu.');
        }

        // Mengambil data mahasiswa
        $mahasiswa = Mahasiswa::find($mahasiswaId);

        if (!$mahasiswa) {
            $request->session()->forget('portal_mahasiswa_id');

            return redirect()->route('portal.mahasiswa')
                ->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        // Mengambil riwayat peminjaman mahasiswa
        $riwayat = Peminjaman::with([
            'detailPeminjaman.alat',
            'pengembalian',
        ])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->latest()
            ->paginate(10);

        // Menampilkan halaman riwayat
        return view('portal-mahasiswa.riwayat', compact(
            'mahasiswa',
            'riwayat'
        ));
    }
}
