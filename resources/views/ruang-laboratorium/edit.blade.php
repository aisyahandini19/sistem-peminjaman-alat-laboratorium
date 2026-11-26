@extends('layouts.dashboard')

@section('title', 'Edit Ruang Laboratorium')
@section('heading', 'Edit Ruang Laboratorium')

@section('content')
    <style>
        .ruang-form-card {
            background: white;
            padding: 26px;
            border-radius: 16px;
            border: 1px solid #eee;
            max-width: 900px;
        }

        .ruang-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .ruang-field {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 0;
        }

        .ruang-field.full {
            grid-column: 1 / -1;
        }

        .ruang-field label {
            font-size: 14px;
            font-weight: 600;
            color: #433b68;
        }

        .ruang-field input,
        .ruang-field textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            border: 1px solid #ddd6fe;
            border-radius: 10px;
            font: inherit;
            background: white;
        }

        .ruang-field textarea {
            min-height: 110px;
            resize: vertical;
        }

        .ruang-actions {
            display: flex;
            gap: 10px;
            margin-top: 24px;
            flex-wrap: wrap;
        }

        .ruang-btn {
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

        .ruang-btn:hover {
            background: #5745d1;
        }

        .ruang-btn-secondary {
            background: #f1eff8;
            color: #5546a5;
        }

        .ruang-error {
            color: #c62828;
            font-size: 13px;
        }

        .ruang-alert {
            background: #fff0f0;
            color: #b42318;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        @media (max-width: 650px) {
            .ruang-form-grid {
                grid-template-columns: 1fr;
            }

            .ruang-field.full {
                grid-column: auto;
            }
        }
    </style>

    <div class="ruang-form-card">
        <h3 style="margin-top: 0;">Informasi Ruang Laboratorium</h3>

        <p style="color: #777; font-size: 14px;">
            Perbarui informasi ruang laboratorium dengan benar.
        </p>

        @if ($errors->any())
            <div class="ruang-alert">
                <strong>Periksa kembali isian berikut:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('ruang-laboratorium.update', $ruangLaboratorium->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="ruang-form-grid">

                {{-- Kode Ruang --}}
                <div class="ruang-field">
                    <label for="kode_ruang">Kode Ruang *</label>

                    <input type="text" id="kode_ruang" name="kode_ruang"
                        value="{{ old('kode_ruang', $ruangLaboratorium->kode_ruang) }}" required>

                    @error('kode_ruang')
                        <span class="ruang-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Nama Laboratorium --}}
                <div class="ruang-field">
                    <label for="nama_ruang">Nama Laboratorium *</label>

                    <input type="text" id="nama_ruang" name="nama_ruang"
                        value="{{ old('nama_ruang', $ruangLaboratorium->nama_ruang) }}" required>

                    @error('nama_ruang')
                        <span class="ruang-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Kelas --}}
                <div class="ruang-field">
                    <label for="kelas">Kelas *</label>

                    <input type="text" id="kelas" name="kelas"
                        value="{{ old('kelas', $ruangLaboratorium->kelas) }}" required>

                    @error('kelas')
                        <span class="ruang-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Lokasi --}}
                <div class="ruang-field">
                    <label for="lokasi">Lokasi *</label>

                    <input type="text" id="lokasi" name="lokasi"
                        value="{{ old('lokasi', $ruangLaboratorium->lokasi) }}" required>

                    @error('lokasi')
                        <span class="ruang-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Keterangan --}}
                <div class="ruang-field full">
                    <label for="keterangan">Keterangan</label>

                    <textarea id="keterangan" name="keterangan">{{ old('keterangan', $ruangLaboratorium->keterangan) }}</textarea>

                    @error('keterangan')
                        <span class="ruang-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="ruang-actions">
                <button type="submit" class="ruang-btn">
                    Simpan Perubahan
                </button>

                <a href="{{ route('ruang-laboratorium.index') }}" class="ruang-btn ruang-btn-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
