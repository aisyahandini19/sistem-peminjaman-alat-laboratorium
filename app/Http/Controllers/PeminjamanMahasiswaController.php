<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Alat;
use App\Models\Mahasiswa;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;

class PeminjamanMahasiswaController extends Controller
{
    // Memastikan mahasiswa sudah masuk melalui NIM
    private function getMahasiswa(Request $request)
    {
        $mahasiswaId = $request->session()->get('portal_mahasiswa_id');

        if (!$mahasiswaId) {
            return null;
        }

        return Mahasiswa::find($mahasiswaId);
    }

    // Menampilkan daftar alat
    public function index(Request $request)
    {
        $mahasiswa = $this->getMahasiswa($request);

        if (!$mahasiswa) {
            $request->session()->forget('portal_mahasiswa_id');

            return redirect()->route('portal.mahasiswa')
                ->with('error', 'Silakan masukkan NIM terlebih dahulu.');
        }

        $alat = Alat::with(['category', 'ruang'])
            ->where('status', 'tersedia')
            ->where('stok', '>', 0)
            ->latest()
            ->paginate(9);

        return view('portal-mahasiswa.peminjaman.index', compact(
            'mahasiswa',
            'alat'
        ));
    }

    // Menampilkan formulir pengajuan
    public function create(Request $request, $alat)
    {
        $mahasiswa = $this->getMahasiswa($request);

        if (!$mahasiswa) {
            $request->session()->forget('portal_mahasiswa_id');

            return redirect()->route('portal.mahasiswa')
                ->with('error', 'Silakan masukkan NIM terlebih dahulu.');
        }

        $alat = Alat::with(['category', 'ruang'])
            ->where('status', 'tersedia')
            ->where('stok', '>', 0)
            ->findOrFail($alat);

        return view('portal-mahasiswa.peminjaman.create', compact(
            'mahasiswa',
            'alat'
        ));
    }

    // Menyimpan pengajuan peminjaman
    public function store(Request $request, $alat)
    {
        $mahasiswa = $this->getMahasiswa($request);

        if (!$mahasiswa) {
            $request->session()->forget('portal_mahasiswa_id');

            return redirect()->route('portal.mahasiswa')
                ->with('error', 'Silakan masukkan NIM terlebih dahulu.');
        }

        $validated = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_pinjam' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_rencana_kembali' => [
                'required',
                'date',
                'after_or_equal:tanggal_pinjam',
            ],
            'tujuan' => ['required', 'string', 'max:1000'],
        ], [
            'jumlah.required' => 'Jumlah alat wajib diisi.',
            'jumlah.min' => 'Jumlah alat minimal 1.',
            'tanggal_pinjam.required' => 'Tanggal pinjam wajib diisi.',
            'tanggal_pinjam.after_or_equal' => 'Tanggal pinjam tidak boleh sebelum hari ini.',
            'tanggal_rencana_kembali.required' => 'Tanggal rencana kembali wajib diisi.',
            'tanggal_rencana_kembali.after_or_equal' => 'Tanggal kembali harus sama atau setelah tanggal pinjam.',
            'tujuan.required' => 'Tujuan peminjaman wajib diisi.',
        ]);

        DB::transaction(function () use ($validated, $mahasiswa, $alat) {

            // Mengunci data alat sementara agar stok tidak terlewati
            $dataAlat = Alat::whereKey($alat)
                ->lockForUpdate()
                ->firstOrFail();

            if ($dataAlat->status !== 'tersedia' || $dataAlat->stok < $validated['jumlah']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'jumlah' => 'Stok alat tidak mencukupi. Silakan periksa kembali jumlah yang diajukan.',
                ]);
            }

            // Membuat data pengajuan
            $peminjaman = Peminjaman::create([
                'mahasiswa_id' => $mahasiswa->id,
                'tanggal_pengajuan' => now()->toDateString(),
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_rencana_kembali' => $validated['tanggal_rencana_kembali'],
                'tujuan' => $validated['tujuan'],
                'status' => 'menunggu',
            ]);

            // Membuat detail alat yang diajukan
            DetailPeminjaman::create([
                'peminjaman_id' => $peminjaman->id,
                'alat_id' => $dataAlat->id,
                'jumlah' => $validated['jumlah'],
                'kondisi_sebelum' => 'baik',
            ]);
        });

        return redirect()->route('portal.mahasiswa.peminjaman')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim dan sedang menunggu persetujuan petugas.');
    }
}
