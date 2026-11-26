<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PengembalianController extends Controller
{
    // Memeriksa mahasiswa yang sedang login melalui session portal
    private function getMahasiswa(Request $request)
    {
        $mahasiswaId = $request->session()->get('portal_mahasiswa_id');

        if (!$mahasiswaId) {
            return null;
        }

        return Mahasiswa::find($mahasiswaId);
    }

    // Menampilkan daftar peminjaman yang dapat diajukan pengembaliannya
    public function index(Request $request)
    {
        $mahasiswa = $this->getMahasiswa($request);

        if (!$mahasiswa) {
            $request->session()->forget('portal_mahasiswa_id');

            return redirect()->route('portal.mahasiswa')
                ->with('error', 'Silakan masukkan NIM terlebih dahulu.');
        }

        $peminjaman = Peminjaman::with([
            'detailPeminjaman.alat',
            'pengembalian'
        ])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->whereIn('status', ['disetujui', 'dipinjam'])
            ->latest()
            ->paginate(10);

        return view('portal-mahasiswa.pengembalian.index', compact(
            'mahasiswa',
            'peminjaman'
        ));
    }

    // Menampilkan formulir pengembalian
    public function create(Request $request, $id)
    {
        $mahasiswa = $this->getMahasiswa($request);

        if (!$mahasiswa) {
            return redirect()->route('portal.mahasiswa')
                ->with('error', 'Silakan masuk kembali ke portal mahasiswa.');
        }

        $peminjaman = Peminjaman::with([
            'detailPeminjaman.alat',
            'pengembalian'
        ])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->whereIn('status', ['disetujui', 'dipinjam'])
            ->findOrFail($id);

        if ($peminjaman->pengembalian) {
            return redirect()->route('portal.mahasiswa.pengembalian')
                ->with('error', 'Pengajuan pengembalian untuk peminjaman ini sudah ada.');
        }

        return view('portal-mahasiswa.pengembalian.create', compact(
            'mahasiswa',
            'peminjaman'
        ));
    }

    // Menyimpan pengajuan pengembalian
    public function store(Request $request, $id)
    {
        $mahasiswa = $this->getMahasiswa($request);

        if (!$mahasiswa) {
            return redirect()->route('portal.mahasiswa')
                ->with('error', 'Silakan masuk kembali ke portal mahasiswa.');
        }

        $request->validate([
            'tanggal_pengembalian' => ['required', 'date'],
            'catatan' => ['nullable', 'string'],
            'details' => ['required', 'array', 'min:1'],
            'details.*.jumlah_dikembalikan' => ['required', 'integer', 'min:1'],
            'details.*.kondisi' => ['required', 'in:baik,rusak,hilang'],
            'details.*.catatan' => ['nullable', 'string'],
            'details.*.foto_kondisi' => ['nullable', 'image', 'max:2048'],
        ]);

        $peminjaman = Peminjaman::with('detailPeminjaman')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->whereIn('status', ['disetujui', 'dipinjam'])
            ->findOrFail($id);

        if (Pengembalian::where('peminjaman_id', $peminjaman->id)->exists()) {
            return redirect()->route('portal.mahasiswa.pengembalian')
                ->with('error', 'Pengajuan pengembalian untuk peminjaman ini sudah ada.');
        }

        $detailPeminjaman = $peminjaman->detailPeminjaman->keyBy('id');

        foreach ($request->details as $detailId => $detail) {
            if (!$detailPeminjaman->has($detailId)) {
                return back()->withErrors([
                    'details' => 'Terdapat detail alat yang tidak sesuai dengan peminjaman.'
                ])->withInput();
            }

            if ((int) $detail['jumlah_dikembalikan'] >
                (int) $detailPeminjaman[$detailId]->jumlah) {
                return back()->withErrors([
                    'details' => 'Jumlah pengembalian tidak boleh melebihi jumlah yang dipinjam.'
                ])->withInput();
            }
        }

        DB::transaction(function () use ($request, $peminjaman) {
            $pengembalian = Pengembalian::create([
                'peminjaman_id' => $peminjaman->id,
                'petugas_id' => null,
                'tanggal_pengembalian' => $request->tanggal_pengembalian,
                'catatan' => $request->catatan,
                'status' => 'menunggu',
            ]);

            foreach ($request->details as $detailId => $detail) {
                $foto = null;

                if ($request->hasFile("details.$detailId.foto_kondisi")) {
                    $foto = $request->file(
                        "details.$detailId.foto_kondisi"
                    )->store('pengembalian', 'public');
                }

                $pengembalian->detailPengembalian()->create([
                    'detail_peminjaman_id' => $detailId,
                    'jumlah_dikembalikan' => $detail['jumlah_dikembalikan'],
                    'kondisi' => $detail['kondisi'],
                    'foto_kondisi' => $foto,
                    'catatan' => $detail['catatan'] ?? null,
                ]);
            }
        });

        return redirect()->route('portal.mahasiswa.pengembalian')
            ->with('success', 'Pengajuan pengembalian berhasil dikirim dan menunggu pemeriksaan petugas.');
    }
}
