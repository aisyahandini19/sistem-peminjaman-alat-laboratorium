
@extends('layouts.dashboard')

@section('title', 'Detail Alat')
@section('heading', 'Detail Alat Laboratorium')

@section('content')
<style>
    .detail-card { background:white; padding:26px; border:1px solid #eee; border-radius:16px; max-width:900px; }
    .detail-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:20px; }
    .detail-item { padding:14px; background:#faf9ff; border-radius:10px; }
    .detail-label { color:#777; font-size:13px; margin-bottom:7px; }
    .detail-value { color:#352d59; font-weight:600; overflow-wrap:anywhere; }
    .detail-btn { display:inline-block; padding:11px 16px; border-radius:10px; background:#6d5ce8; color:white; text-decoration:none; }
    .detail-secondary { background:#f1eff8; color:#5546a5; }
    @media(max-width:600px) { .detail-grid { grid-template-columns:1fr; } }
</style>

<div class="detail-card">
    <div style="display:flex;justify-content:space-between;gap:15px;flex-wrap:wrap;align-items:center;margin-bottom:22px;">
        <div>
            <h3 style="margin:0 0 6px;">{{ $alat->nama_alat }}</h3>
            <span style="color:#777;font-size:14px;">Kode: {{ $alat->kode_alat }}</span>
        </div>
        <a href="{{ route('alat.edit', $alat->id) }}" class="detail-btn">Edit Alat</a>
    </div>

    @if ($alat->foto)
        <img src="{{ asset('storage/' . $alat->foto) }}"
             alt="Foto {{ $alat->nama_alat }}"
             style="width:100%;max-width:360px;max-height:260px;object-fit:contain;background:#faf9ff;border-radius:12px;margin-bottom:24px;">
    @else
        <div style="padding:35px;background:#faf9ff;border-radius:12px;text-align:center;color:#777;margin-bottom:24px;">
            📦 Belum ada foto alat
        </div>
    @endif

    <div class="detail-grid">
        <div class="detail-item">
            <div class="detail-label">Kode Alat</div>
            <div class="detail-value">{{ $alat->kode_alat }}</div>
        </div>

        <div class="detail-item">
            <div class="detail-label">Nama Alat</div>
            <div class="detail-value">{{ $alat->nama_alat }}</div>
        </div>

        <div class="detail-item">
            <div class="detail-label">Ruang Laboratorium</div>
            <div class="detail-value">{{ $alat->ruang?->nama_ruang ?? $alat->ruang?->nama ?? 'Belum ditentukan' }}</div>
        </div>

        <div class="detail-item">
            <div class="detail-label">Stok</div>
            <div class="detail-value">{{ $alat->stok }} unit</div>
        </div>

        <div class="detail-item">
            <div class="detail-label">Kondisi</div>
            <div class="detail-value">{{ ucfirst($alat->kondisi ?? '-') }}</div>
        </div>

        <div class="detail-item">
            <div class="detail-label">Status</div>
            <div class="detail-value">{{ ucfirst($alat->status ?? '-') }}</div>
        </div>

        <div class="detail-item" style="grid-column:1/-1;">
            <div class="detail-label">Deskripsi</div>
            <div class="detail-value" style="font-weight:400;line-height:1.7;">
                {{ $alat->deskripsi ?: 'Belum ada deskripsi.' }}
            </div>
        </div>
    </div>

    <div style="margin-top:24px;">
        <a href="{{ route('alat.index') }}" class="detail-btn detail-secondary">Kembali ke Data Alat</a>
    </div>
</div>
@endsection
