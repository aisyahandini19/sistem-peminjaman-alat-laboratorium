@extends('layouts.dashboard')

@section('title', 'Detail Mahasiswa')
@section('heading', 'Detail Mahasiswa')

@section('content')

    <style>
        .detail-mahasiswa {
            color: #30254b;
        }

        .detail-banner {
            background: linear-gradient(110deg, #513091, #7950d1, #a889e9);
            color: white;
            padding: 25px 30px;
            border-radius: 16px;
            margin-bottom: 22px;
        }

        .detail-banner h2 {
            font-size: 23px;
            font-weight: 700;
            margin: 0 0 7px;
        }

        .detail-banner p {
            color: #eee7ff;
            font-size: 13px;
            margin: 0;
        }

        .detail-panel {
            background: white;
            border: 1px solid #eeeaf6;
            border-radius: 16px;
            padding: 27px;
            box-shadow: 0 5px 20px #30205b08;
        }

        .detail-panel h3 {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .detail-description {
            font-size: 12px;
            color: #918ba2;
            margin-bottom: 25px;
        }

        .detail-group {
            margin-bottom: 19px;
        }

        .detail-group label {
            display: block;
            font-size: 13px;
            font-weight: 650;
            margin-bottom: 8px;
            color: #493b66;
        }

        .detail-value {
            min-height: 45px;
            display: flex;
            align-items: center;
            padding: 0 14px;
            border: 1px solid #e5dff0;
            border-radius: 10px;
            font-size: 13px;
            color: #30254b;
            background: #fcfbff;
        }

        .detail-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 15px;
            border-top: 1px solid #f0edf6;
            margin-top: 10px;
        }

        .btn-kembali,
        .btn-edit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 0 19px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-kembali {
            background: #f1eef7;
            color: #625477;
        }

        .btn-edit {
            background: #59349e;
            color: white;
        }

        .btn-edit:hover {
            background: #7048bd;
            color: white;
        }

        .btn-kembali:hover {
            background: #e8e2f1;
            color: #493b66;
        }

        @media(max-width: 600px) {
            .detail-panel {
                padding: 19px;
            }

            .detail-actions {
                flex-direction: column-reverse;
            }

            .btn-kembali,
            .btn-edit {
                width: 100%;
            }
        }
    </style>

    <div class="detail-mahasiswa">

        <div class="detail-banner">
            <h2>
                <i class="fa-solid fa-user-graduate"></i>
                Detail Mahasiswa
            </h2>
            <p>Informasi lengkap mahasiswa yang telah terdaftar di sistem LabCare.</p>
        </div>

        <div class="detail-panel">

            <h3>Informasi Mahasiswa</h3>
            <p class="detail-description">
                Berikut merupakan informasi data mahasiswa.
            </p>

            <div class="detail-group">
                <label>Nomor Induk Mahasiswa (NIM)</label>
                <div class="detail-value">{{ $mahasiswa->nim }}</div>
            </div>

            <div class="detail-group">
                <label>Nama Lengkap Mahasiswa</label>
                <div class="detail-value">{{ $mahasiswa->nama }}</div>
            </div>

            <div class="detail-group">
                <label>Program Studi</label>
                <div class="detail-value">{{ $mahasiswa->prodi }}</div>
            </div>

            <div class="detail-group">
                <label>Kelas</label>
                <div class="detail-value">{{ $mahasiswa->kelas }}</div>
            </div>

            <div class="detail-actions">
                <a href="{{ route('mahasiswa.index') }}" class="btn-kembali">
                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali
                </a>

                <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}" class="btn-edit">
                    <i class="fa-solid fa-pen-to-square"></i>
                    Edit Mahasiswa
                </a>
            </div>

        </div>
    </div>

@endsection
