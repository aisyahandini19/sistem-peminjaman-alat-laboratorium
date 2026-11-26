<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;

class DetailTransaksiController extends Controller
{
    public function show($id)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        abort_unless(
            $user && in_array($user->role, ['admin', 'petugas'], true),
            403
        );

        $peminjaman = Peminjaman::with([
            'mahasiswa',
            'petugas',
            'detailPeminjaman.alat',
            'pengembalian.petugas',
            'pengembalian.detailPengembalian.detailPeminjaman.alat',
        ])->findOrFail($id);

        return view('admin.transaksi.detail', compact('peminjaman'));
    }
}
