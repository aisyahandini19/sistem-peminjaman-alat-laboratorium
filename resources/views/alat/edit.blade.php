
@extends('layouts.dashboard')

@section('title', 'Edit Alat')
@section('heading', 'Edit Data Alat')

@section('content')
<style>
    .alat-card { background:white; padding:26px; border:1px solid #eee; border-radius:16px; max-width:900px; }
    .alat-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:18px; }
    .alat-field { display:flex; flex-direction:column; gap:8px; }
    .alat-field label { font-weight:600; font-size:14px; color:#433b68; }
    .alat-field input,.alat-field select,.alat-field textarea { width:100%; box-sizing:border-box; padding:12px; border:1px solid #ddd6fe; border-radius:10px; font:inherit; }
    .full { grid-column:1/-1; }
    .alat-btn { display:inline-block; padding:11px 17px; border:0; border-radius:10px; background:#6d5ce8; color:white; text-decoration:none; cursor:pointer; }
    .secondary { background:#f1eff8; color:#5546a5; }
    .alat-error { color:#c62828; font-size:13px; }
    @media(max-width:650px) { .alat-grid { grid-template-columns:1fr; } .full { grid-column:auto; } }
</style>

<div class="alat-card">
    <h3 style="margin-top:0;">Perbarui Informasi Alat</h3>

    @if ($errors->any())
        <div style="background:#fff0f0;color:#b42318;padding:14px;border-radius:10px;margin-bottom:20px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('alat.update', $alat->id) }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="alat-grid">
            <div class="alat-field">
                <label for="kode_alat">Kode Alat *</label>
                <input id="kode_alat" name="kode_alat"
                       value="{{ old('kode_alat', $alat->kode_alat) }}" required>
                @error('kode_alat') <span class="alat-error">{{ $message }}</span> @enderror
            </div>

            <div class="alat-field">
                <label for="nama_alat">Nama Alat *</label>
                <input id="nama_alat" name="nama_alat"
                       value="{{ old('nama_alat', $alat->nama_alat) }}" required>
                @error('nama_alat') <span class="alat-error">{{ $message }}</span> @enderror
            </div>

            <div class="alat-field">
                <label for="ruang_id">Ruang Laboratorium</label>
                <select id="ruang_id" name="ruang_id">
                    <option value="">-- Pilih Ruang --</option>
                    @foreach ($ruang as $r)
                        <option value="{{ $r->id }}"
                            @selected((string) old('ruang_id', $alat->ruang_id) === (string) $r->id)>
                            {{ $r->nama_ruang ?? $r->nama ?? ('Ruang #' . $r->id) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="alat-field">
                <label for="stok">Stok *</label>
                <input type="number" id="stok" name="stok" min="0"
                       value="{{ old('stok', $alat->stok) }}" required>
            </div>

            <div class="alat-field">
                <label for="kondisi">Kondisi *</label>
                <select id="kondisi" name="kondisi" required>
                    @foreach (['baik', 'rusak ringan', 'rusak berat'] as $k)
                        <option value="{{ $k }}"
                            @selected(old('kondisi', $alat->kondisi) === $k)>
                            {{ ucfirst($k) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="alat-field">
                <label for="status">Status *</label>
                <select id="status" name="status" required>
                    @foreach (['tersedia', 'dipinjam', 'tidak tersedia'] as $s)
                        <option value="{{ $s }}"
                            @selected(old('status', $alat->status) === $s)>
                            {{ ucfirst($s) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="alat-field full">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi', $alat->deskripsi) }}</textarea>
            </div>

            <div class="alat-field full">
                <label for="foto">Ganti Foto Alat (opsional)</label>

                @if ($alat->foto)
                    <img src="{{ asset('storage/' . $alat->foto) }}"
                         alt="Foto {{ $alat->nama_alat }}"
                         style="width:150px;height:110px;object-fit:cover;border-radius:10px;">
                @endif

                <input type="file" id="foto" name="foto"
                       accept=".jpg,.jpeg,.png,.webp">
                <small style="color:#777;">Kosongkan jika tidak ingin mengganti foto. Maksimal 2 MB.</small>
                @error('foto') <span class="alat-error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div style="display:flex;gap:10px;margin-top:24px;">
            <button type="submit" class="alat-btn">Simpan Perubahan</button>
            <a href="{{ route('alat.index') }}" class="alat-btn secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
