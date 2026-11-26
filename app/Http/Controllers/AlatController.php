<?php

namespace App\Http\Controllers;
use App\Models\Alat;
use App\Models\RuangLaboratorium;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class AlatController extends Controller
{
    public function index(Request $request)
    {
        $query = Alat::query();

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('nama_alat', 'like', "%{$cari}%")
                  ->orWhere('kode_alat', 'like', "%{$cari}%");
            });
        }

        $alat = $query->latest()->paginate(10)->withQueryString();

        return view('alat.index', compact('alat'));
    }

    public function create()
    {
    $categories = DB::table('categories')
        ->orderBy('nama_kategori')
        ->get();

    $ruang = DB::table('ruang_laboratorium')->get();

    return view('alat.create', compact('categories', 'ruang'));
    }

    public function store(Request $request)
    {
    $data = $request->validate([
        'category_id' => 'required|exists:categories,id',
        'ruang_id'    => 'nullable|exists:ruang_laboratorium,id',
        'kode_alat'   => 'required|string|max:255|unique:alat,kode_alat',
        'nama_alat'   => 'required|string|max:255',
        'deskripsi'   => 'nullable|string',
        'stok'        => 'required|integer|min:0',
        'kondisi'     => 'required|in:baik,rusak ringan,rusak berat',
        'status'      => 'required|in:tersedia,dipinjam,tidak tersedia',
        'foto'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    if ($request->hasFile('foto')) {
        $data['foto'] = $request->file('foto')
            ->store('foto-alat', 'public');
    }

    Alat::create($data);

    return redirect()
        ->route('alat.index')
        ->with('success', 'Data alat berhasil ditambahkan.');
    }

    public function show(Alat $alat)
    {
        $alat->load('ruang');

        return view('alat.show', compact('alat'));
    }

    public function edit(Alat $alat)
    {
        $ruang = RuangLaboratorium::all();

        return view('alat.edit', compact('alat', 'ruang'));
    }

    public function update(Request $request, Alat $alat)
    {
        $data = $request->validate([
            'kode_alat' => [
                'required',
                'string',
                'max:50',
                Rule::unique('alat', 'kode_alat')->ignore($alat->id),
            ],
            'nama_alat' => 'required|string|max:255',
            'ruang_id' => 'nullable|exists:ruang_laboratorium,id',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|string|max:50',
            'status' => 'required|string|max:50',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($alat->foto) {
                Storage::disk('public')->delete($alat->foto);
            }

            $data['foto'] = $request->file('foto')
                ->store('foto-alat', 'public');
        }

        $alat->update($data);

        return redirect()
            ->route('alat.index')
            ->with('success', 'Data alat berhasil diperbarui.');
    }

    public function destroy(Alat $alat)
    {
        // Cegah penghapusan jika alat sudah tercatat dalam transaksi.
        $tabelRelasi = [
            'detail_peminjaman',
            'detail_pengembalian',
        ];

        foreach ($tabelRelasi as $tabel) {
            if (
                Schema::hasTable($tabel) &&
                Schema::hasColumn($tabel, 'alat_id') &&
                DB::table($tabel)->where('alat_id', $alat->id)->exists()
            ) {
                return redirect()
                    ->route('alat.index')
                    ->with(
                        'error',
                        'Alat tidak dapat dihapus karena sudah tercatat dalam transaksi.'
                    );
            }
        }

        if ($alat->foto) {
            Storage::disk('public')->delete($alat->foto);
        }

        $alat->delete();

        return redirect()
            ->route('alat.index')
            ->with('success', 'Data alat berhasil dihapus.');
    }
}
