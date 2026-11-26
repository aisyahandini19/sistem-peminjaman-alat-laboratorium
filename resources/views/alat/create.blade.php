@extends('layouts.dashboard')

@section('title', 'Tambah Alat')
@section('heading', 'Tambah Alat Laboratorium')

@section('content')
    <style>
        .alat-form-card {
            background: white;
            padding: 26px;
            border-radius: 16px;
            border: 1px solid #eee;
            max-width: 900px;
        }

        .alat-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .alat-field {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 0;
        }

        .alat-field.full {
            grid-column: 1 / -1;
        }

        .alat-field label {
            font-size: 14px;
            font-weight: 600;
            color: #433b68;
        }

        .alat-field input,
        .alat-field select,
        .alat-field textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            border: 1px solid #ddd6fe;
            border-radius: 10px;
            font: inherit;
            background: white;
        }

        .alat-field textarea {
            min-height: 110px;
            resize: vertical;
        }

        .alat-actions {
            display: flex;
            gap: 10px;
            margin-top: 24px;
            flex-wrap: wrap;
        }

        .alat-btn {
            display: inline-block;
            padding: 11px 17px;
            border: 0;
            border-radius: 10px;
            background: #6d5ce8;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .alat-btn:hover {
            background: #5745d1;
        }

        .alat-btn-secondary {
            background: #f1eff8;
            color: #5546a5;
        }

        .alat-error {
            color: #c62828;
            font-size: 13px;
        }

        .alat-alert {
            background: #fff0f0;
            color: #b42318;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        @media (max-width: 650px) {
            .alat-form-grid {
                grid-template-columns: 1fr;
            }

            .alat-field.full {
                grid-column: auto;
            }
        }
    </style>

    <div class="alat-form-card">
        <h3 style="margin-top: 0;">Informasi Alat</h3>

        <p style="color: #777; font-size: 14px;">
            Isi informasi peralatan laboratorium dengan benar.
        </p>

        @if ($errors->any())
            <div class="alat-alert">
                <strong>Periksa kembali isian berikut:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('alat.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="alat-form-grid">

                {{-- Kode Alat --}}
                <div class="alat-field">
                    <label for="kode_alat">Kode Alat *</label>

                    <input type="text" id="kode_alat" name="kode_alat" value="{{ old('kode_alat') }}" required>

                    @error('kode_alat')
                        <span class="alat-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Nama Alat --}}
                <div class="alat-field">
                    <label for="nama_alat">Nama Alat *</label>

                    <input type="text" id="nama_alat" name="nama_alat" value="{{ old('nama_alat') }}" required>

                    @error('nama_alat')
                        <span class="alat-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Kategori Alat --}}
                <div class="alat-field">
                    <label for="category_id">Kategori Alat *</label>

                    <select id="category_id" name="category_id" required>
                        <option value="">-- Pilih Kategori --</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                {{ $category->nama_kategori }}
                            </option>
                        @endforeach
                    </select>

                    @error('category_id')
                        <span class="alat-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Ruang Laboratorium --}}
                <div class="alat-field">
                    <label for="ruang_id">Ruang Laboratorium</label>

                    <select id="ruang_id" name="ruang_id">
                        <option value="">-- Pilih Ruang --</option>

                        @foreach ($ruang as $r)
                            <option value="{{ $r->id }}" @selected(old('ruang_id') == $r->id)>
                                {{ $r->nama_ruang ?? ($r->nama ?? 'Ruang #' . $r->id) }}
                            </option>
                        @endforeach
                    </select>

                    @error('ruang_id')
                        <span class="alat-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Stok --}}
                <div class="alat-field">
                    <label for="stok">Stok *</label>

                    <input type="number" id="stok" name="stok" min="0" value="{{ old('stok', 0) }}"
                        required>

                    @error('stok')
                        <span class="alat-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Kondisi --}}
                <div class="alat-field">
                    <label for="kondisi">Kondisi *</label>

                    <select id="kondisi" name="kondisi" required>
                        @foreach (['baik', 'rusak ringan', 'rusak berat'] as $kondisi)
                            <option value="{{ $kondisi }}" @selected(old('kondisi', 'baik') === $kondisi)>
                                {{ ucfirst($kondisi) }}
                            </option>
                        @endforeach
                    </select>

                    @error('kondisi')
                        <span class="alat-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="alat-field">
                    <label for="status">Status *</label>

                    <select id="status" name="status" required>
                        @foreach (['tersedia', 'dipinjam', 'tidak tersedia'] as $status)
                            <option value="{{ $status }}" @selected(old('status', 'tersedia') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>

                    @error('status')
                        <span class="alat-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="alat-field full">
                    <label for="deskripsi">Deskripsi</label>

                    <textarea id="deskripsi" name="deskripsi" placeholder="Masukkan keterangan atau spesifikasi alat...">{{ old('deskripsi') }}</textarea>

                    @error('deskripsi')
                        <span class="alat-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Foto --}}
                <div class="alat-field full">
                    <label for="foto">Foto Alat</label>

                    <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png,.webp">

                    <small style="color: #777;">
                        Format JPG, PNG, atau WEBP; maksimal 2 MB.
                    </small>

                    @error('foto')
                        <span class="alat-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="alat-actions">
                <button type="submit" class="alat-btn">
                    Simpan Alat
                </button>

                <a href="{{ route('alat.index') }}" class="alat-btn alat-btn-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
