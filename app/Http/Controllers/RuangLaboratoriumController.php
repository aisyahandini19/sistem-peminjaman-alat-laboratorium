<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RuangLaboratorium;
use Illuminate\Validation\Rule;

class RuangLaboratoriumController extends Controller
{
    public function index()
    {
        $ruangLaboratorium = RuangLaboratorium::withCount('alat')
            ->latest()
            ->paginate(10);

        return view('ruang-laboratorium.index', compact('ruangLaboratorium'));
    }

    public function create()
    {
        return view('ruang-laboratorium.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_ruang' => [
                'required',
                'string',
                'max:50',
                'unique:ruang_laboratorium,kode_ruang',
            ],
            'nama_ruang' => ['required', 'string', 'max:150'],
            'kelas' => ['required', 'string', 'max:100'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ]);

        RuangLaboratorium::create($data);

        return redirect()
            ->route('ruang-laboratorium.index')
            ->with('success', 'Ruang laboratorium berhasil ditambahkan.');
    }

    public function show($id)
    {
        $ruangLaboratorium = RuangLaboratorium::withCount('alat')
            ->findOrFail($id);

        return view('ruang-laboratorium.show', compact('ruangLaboratorium'));
    }

    public function edit(RuangLaboratorium $ruangLaboratorium)
    {
        return view('ruang-laboratorium.edit', compact('ruangLaboratorium'));
    }

    public function update(
        Request $request,
        RuangLaboratorium $ruangLaboratorium
    ) {
        $data = $request->validate([
            'kode_ruang' => [
                'required',
                'string',
                'max:50',
                Rule::unique('ruang_laboratorium', 'kode_ruang')
                    ->ignore($ruangLaboratorium->id),
            ],
            'nama_ruang' => ['required', 'string', 'max:150'],
            'kelas' => ['required', 'string', 'max:100'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $ruangLaboratorium->update($data);

        return redirect()
            ->route('ruang-laboratorium.index')
            ->with('success', 'Ruang laboratorium berhasil diperbarui.');
    }

    public function destroy(RuangLaboratorium $ruangLaboratorium)
    {
        if ($ruangLaboratorium->alat()->exists()) {
            return redirect()
                ->route('ruang-laboratorium.index')
                ->with(
                    'error',
                    'Ruang tidak dapat dihapus karena masih memiliki data alat.'
                );
        }

        $ruangLaboratorium->delete();

        return redirect()
            ->route('ruang-laboratorium.index')
            ->with('success', 'Ruang laboratorium berhasil dihapus.');
    }
}
