@extends('layouts.dashboard')

@section('title', 'Detail Ruang Laboratorium')
@section('heading', 'Detail Ruang Laboratorium')

@section('content')
    <style>
        .detail-card {
            background: white;
            padding: 26px;
            border: 1px solid #eee;
            border-radius: 16px;
            max-width: 900px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .detail-item {
            padding: 14px;
            background: #faf9ff;
            border-radius: 10px;
        }

        .detail-label {
            color: #777;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .detail-value {
            color: #352d59;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .detail-btn {
            display: inline-block;
            padding: 11px 16px;
            border-radius: 10px;
            background: #6d5ce8;
            color: white;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .detail-secondary {
            background: #f1eff8;
            color: #5546a5;
        }

        @media (max-width: 600px) {
            .detail-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="detail-card">

        <div
            style="display:flex;justify-content:space-between;gap:15px;flex-wrap:wrap;align-items:center;margin-bottom:22px;">
            <div>
                <h3 style="margin:0 0 6px;">
                    {{ $ruangLaboratorium->nama_ruang }}
                </h3>

                <span style="color:#777;font-size:14px;">
                    Kode: {{ $ruangLaboratorium->kode_ruang }}
                </span>
            </div>

            <a href="{{ route('ruang-laboratorium.edit', $ruangLaboratorium->id) }}" class="detail-btn">
                Edit Ruang
            </a>
        </div>

        <div class="detail-grid">

            <div class="detail-item">
                <div class="detail-label">Kode Ruang</div>
                <div class="detail-value">
                    {{ $ruangLaboratorium->kode_ruang }}
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Nama Laboratorium</div>
                <div class="detail-value">
                    {{ $ruangLaboratorium->nama_ruang }}
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Lokasi</div>
                <div class="detail-value">
                    {{ $ruangLaboratorium->lokasi ?: 'Belum ditentukan' }}
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Jumlah Alat</div>
                <div class="detail-value">
                    {{ $ruangLaboratorium->alat_count ?? $ruangLaboratorium->alat()->count() }} unit
                </div>
            </div>

            <div class="detail-item" style="grid-column:1/-1;">
                <div class="detail-label">Keterangan</div>
                <div class="detail-value" style="font-weight:400;line-height:1.7;">
                    {{ $ruangLaboratorium->keterangan ?: 'Belum ada keterangan.' }}
                </div>
            </div>

        </div>

        <div style="margin-top:24px;">
            <a href="{{ route('ruang-laboratorium.index') }}" class="detail-btn detail-secondary">
                Kembali ke Ruang Laboratorium
            </a>
        </div>

    </div>
@endsection
