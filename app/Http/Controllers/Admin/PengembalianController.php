<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    // Menampilkan daftar pengembalian
    public function index(Request $request)
    {
        abort_unless(
            in_array(auth()->user()?->role, ['admin', 'petugas'], true),
            403
        );

        $query = Pengembalian::with([
            'peminjaman.mahasiswa',
            'petugas',
            'detailPengembalian.detailPeminjaman.alat'
        ])->latest();

        // Pencarian mahasiswa
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->whereHas('peminjaman.mahasiswa', function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                  ->orWhere('nim', 'like', "%{$cari}%");
            });
        }

        $pengembalian = $query->paginate(10)->withQueryString();

        // Statistik
        $totalPengembalian = Pengembalian::count();

        $totalDetail = \App\Models\DetailPengembalian::count();

        $menungguPengembalian = \App\Models\Peminjaman::whereDoesntHave(
            'pengembalian'
        )->whereIn('status', ['disetujui', 'dipinjam'])->count();

        return view('admin.pengembalian.index', compact(
            'pengembalian',
            'totalPengembalian',
            'totalDetail',
            'menungguPengembalian'
        ));
    }

    // Menampilkan detail pengembalian
    public function show($id)
    {
        abort_unless(
            in_array(auth()->user()?->role, ['admin', 'petugas'], true),
            403
        );

        $pengembalian = Pengembalian::with([
            'peminjaman.mahasiswa',
            'petugas',
            'detailPengembalian.detailPeminjaman.alat'
        ])->findOrFail($id);

        return view('admin.pengembalian.detail', compact('pengembalian'));
    }
}
