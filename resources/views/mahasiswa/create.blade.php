@extends('layouts.dashboard')

@section('title', 'Tambah Mahasiswa')
@section('heading', 'Tambah Mahasiswa')

@section('content')

    <style>
        .form-mahasiswa {
            color: #30254b;
        }

        .form-banner {
            background: linear-gradient(110deg, #513091, #7950d1, #a889e9);
            color: white;
            padding: 25px 30px;
            border-radius: 16px;
            margin-bottom: 22px;
        }

        .form-banner h2 {
            font-size: 23px;
            font-weight: 700;
            margin: 0 0 7px;
        }

        .form-banner p {
            color: #eee7ff;
            font-size: 13px;
            margin: 0;
        }

        .form-panel {
            background: white;
            border: 1px solid #eeeaf6;
            border-radius: 16px;
            padding: 27px;
            box-shadow: 0 5px 20px #30205b08;
        }

        .form-panel h3 {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .form-description {
            font-size: 12px;
            color: #918ba2;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 650;
            margin-bottom: 8px;
            color: #493b66;
        }

        .form-group input {
            width: 100%;
            height: 45px;
            padding: 0 14px;
            border: 1px solid #e5dff0;
            border-radius: 10px;
            outline: none;
            font-size: 13px;
            color: #30254b;
            background: #fcfbff;
        }

        .form-group input:focus {
            border-color: #8054d2;
            box-shadow: 0 0 0 3px #8054d21a;
        }

        .form-group input::placeholder {
            color: #aaa4b8;
        }

        .form-hint {
            display: block;
            margin-top: 6px;
            font-size: 11px;
            color: #9690a5;
        }

        .form-error {
            color: #d9364f;
            font-size: 12px;
            margin-top: 6px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 15px;
            border-top: 1px solid #f0edf6;
            margin-top: 10px;
        }

        .btn-kembali,
        .btn-simpan {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 0 19px;
            border-radius: 9px;
            text-decoration: none;
            border: none;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-kembali {
            background: #f1eef7;
            color: #625477;
        }

        .btn-simpan {
            background: #59349e;
            color: white;
        }

        .btn-simpan:hover {
            background: #7048bd;
            color: white;
        }

        .btn-kembali:hover {
            background: #e8e2f1;
            color: #493b66;
        }

        @media(max-width: 600px) {
            .form-panel {
                padding: 19px;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .btn-kembali,
            .btn-simpan {
                width: 100%;
            }
        }
    </style>

    <div class="form-mahasiswa">

        {{-- Banner halaman --}}
        <div class="form-banner">
            <h2>
                <i class="fa-solid fa-user-plus"></i>
                Tambah Mahasiswa
            </h2>
            <p>Masukkan informasi mahasiswa yang akan didaftarkan ke sistem LabCare.</p>
        </div>

        {{-- Form tambah mahasiswa --}}
        <div class="form-panel">

            <h3>Informasi Mahasiswa</h3>
            <p class="form-description">
                Lengkapi seluruh data mahasiswa dengan benar.
            </p>

            @if ($errors->any())
                <div
                    style="background:#fff0f0; color:#b83242; padding:13px 16px;
                border-radius:10px; margin-bottom:20px; font-size:13px;">
                    <strong>Data belum berhasil disimpan.</strong>
                    <ul style="margin:8px 0 0 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('mahasiswa.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="nim">Nomor Induk Mahasiswa (NIM)</label>
                    <input type="text" id="nim" name="nim" value="{{ old('nim') }}"
                        placeholder="Contoh: 2301001" maxlength="20" required>
                    @error('nim')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="nama">Nama Lengkap Mahasiswa</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}"
                        placeholder="Masukkan nama lengkap mahasiswa" maxlength="100" required>
                    @error('nama')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="prodi">Program Studi</label>
                    <input type="text" id="prodi" name="prodi" value="{{ old('prodi') }}"
                        placeholder="Contoh: Teknik Informatika" maxlength="100" required>
                    @error('prodi')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="kelas">Kelas</label>
                    <input type="text" id="kelas" name="kelas" value="{{ old('kelas') }}"
                        placeholder="Contoh: TI-1A" maxlength="50" required>
                    @error('kelas')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-actions">
                    <a href="{{ route('mahasiswa.index') }}" class="btn-kembali">
                        <i class="fa-solid fa-arrow-left"></i>
                        Kembali
                    </a>

                    <button type="submit" class="btn-simpan">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Simpan Mahasiswa
                    </button>
                </div>

            </form>
        </div>
    </div>

@endsection
