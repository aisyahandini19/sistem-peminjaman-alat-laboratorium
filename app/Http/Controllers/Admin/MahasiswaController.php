<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use Illuminate\Support\Str;

class MahasiswaController extends Controller
{

    public function index()
    {
    $mahasiswa = Mahasiswa::latest()->get();

    return view('mahasiswa.index', compact('mahasiswa'));
    }

    public function create()
{
    return view('mahasiswa.create');
}

public function store(Request $request)
{
    // Validasi data mahasiswa
    $validated = $request->validate([
        'nim' => 'required|string|max:20|unique:mahasiswa,nim',
        'nama' => 'required|string|max:100',
        'prodi' => 'required|string|max:100',
        'kelas' => 'required|string|max:50',
    ]);

    // Membuat token QR secara otomatis
    $validated['qr_token'] = Str::random(64);

    // Menyimpan data ke database
    Mahasiswa::create($validated);

    return redirect()
        ->route('mahasiswa.index')
        ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }


public function show(string $id)
{
    $mahasiswa = Mahasiswa::findOrFail($id);

    return view('mahasiswa.show', compact('mahasiswa'));
}

public function edit(string $id)
{
    $mahasiswa = Mahasiswa::findOrFail($id);

    return view('mahasiswa.edit', compact('mahasiswa'));
}

public function update(Request $request, string $id)
{
    $mahasiswa = Mahasiswa::findOrFail($id);

    $validated = $request->validate([
        'nim' => 'required|string|max:20|unique:mahasiswa,nim,' . $mahasiswa->id,
        'nama' => 'required|string|max:100',
        'prodi' => 'required|string|max:100',
        'kelas' => 'required|string|max:50',
    ]);

    $mahasiswa->update($validated);

    return redirect()
        ->route('mahasiswa.index')
        ->with('success', 'Data mahasiswa berhasil diperbarui.');
}

public function destroy(string $id)
{
    $mahasiswa = Mahasiswa::findOrFail($id);

    $mahasiswa->delete();

    return redirect()
        ->route('mahasiswa.index')
        ->with('success', 'Data mahasiswa berhasil dihapus.');
}
}
