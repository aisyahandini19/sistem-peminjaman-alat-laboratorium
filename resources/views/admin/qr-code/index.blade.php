@extends('layouts.dashboard')

@section('title', 'QR Code Mahasiswa')
@section('heading', 'QR Code Mahasiswa')
@section('hide-page-heading', true)

@section('content')

    <div class="qr-page">

        <style>
            .qr-page {
                color: #302849;
                padding-bottom: 25px;
            }

            .qr-page * {
                box-sizing: border-box;
            }

            .qr-header {
                background: linear-gradient(120deg, #6844a5, #9270ce);
                border-radius: 18px;
                padding: 28px 32px;
                color: white;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 20px;
                margin-bottom: 25px;
                overflow: hidden;
            }

            .qr-header h2 {
                font-size: 23px;
                font-weight: 700;
                margin: 0 0 9px;
            }

            .qr-header p {
                margin: 0;
                font-size: 13px;
                line-height: 1.7;
                color: rgba(255, 255, 255, .88);
                max-width: 550px;
            }

            .qr-header-icon {
                width: 85px;
                height: 85px;
                min-width: 85px;
                border-radius: 22px;
                background: rgba(255, 255, 255, .16);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 43px;
            }

            .qr-main-card {
                background: #fff;
                border: 1px solid #eeeaf5;
                border-radius: 18px;
                padding: 30px;
                display: grid;
                grid-template-columns: minmax(0, 1fr) minmax(280px, 340px);
                gap: 35px;
                align-items: center;
                box-shadow: 0 5px 20px rgba(48, 40, 73, .035);
            }

            .qr-info h3 {
                font-size: 19px;
                font-weight: 700;
                margin: 0 0 12px;
                color: #302849;
            }

            .qr-info>p {
                color: #817b91;
                font-size: 13px;
                line-height: 1.8;
                margin-bottom: 22px;
            }

            .qr-detail {
                display: flex;
                gap: 12px;
                margin-bottom: 17px;
                align-items: flex-start;
            }

            .qr-detail-icon {
                width: 37px;
                height: 37px;
                min-width: 37px;
                border-radius: 11px;
                background: #f2edfb;
                color: #7653b5;
                display: flex;
                justify-content: center;
                align-items: center;
                font-size: 16px;
            }

            .qr-detail-text strong {
                display: block;
                font-size: 13px;
                margin-bottom: 4px;
                color: #3b3155;
            }

            .qr-detail-text span {
                font-size: 12px;
                color: #888197;
                line-height: 1.6;
                display: block;
            }

            .qr-url-box {
                background: #f8f6fc;
                border: 1px solid #eee9f6;
                border-radius: 11px;
                padding: 13px 15px;
                margin-top: 22px;
                overflow-wrap: anywhere;
            }

            .qr-url-box small {
                display: block;
                font-size: 11px;
                color: #928ba1;
                margin-bottom: 6px;
            }

            .qr-url-box span {
                color: #65469c;
                font-size: 12px;
                font-weight: 600;
            }

            .qr-preview {
                background: #faf9fd;
                border: 1px solid #eeeaf5;
                border-radius: 16px;
                padding: 25px 20px;
                text-align: center;
            }

            .qr-preview-label {
                font-size: 12px;
                font-weight: 700;
                color: #65528a;
                margin-bottom: 17px;
            }

            .qr-image-wrapper {
                background: white;
                padding: 15px;
                border: 1px solid #eeeaf5;
                border-radius: 14px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .qr-image-wrapper img {
                width: 230px;
                max-width: 100%;
                display: block;
            }

            .qr-preview p {
                font-size: 11px;
                color: #918a9e;
                line-height: 1.7;
                margin: 15px 0 18px;
            }

            .qr-download-btn {
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 8px;
                width: 100%;
                padding: 12px 18px;
                background: #7651b5;
                color: white;
                text-decoration: none;
                border-radius: 10px;
                font-size: 13px;
                font-weight: 600;
                transition: .2s;
            }

            .qr-download-btn:hover {
                background: #603c9e;
                color: white;
                transform: translateY(-1px);
            }

            .qr-note {
                display: flex;
                gap: 13px;
                padding: 18px 20px;
                background: #f4f0fb;
                border: 1px solid #e9e0f6;
                border-radius: 14px;
                margin-top: 22px;
            }

            .qr-note-icon {
                font-size: 20px;
                color: #7651b5;
            }

            .qr-note strong {
                display: block;
                font-size: 13px;
                color: #60438f;
                margin-bottom: 5px;
            }

            .qr-note p {
                font-size: 12px;
                color: #81758f;
                line-height: 1.7;
                margin: 0;
            }

            @media (max-width: 850px) {
                .qr-main-card {
                    grid-template-columns: 1fr;
                }

                .qr-preview {
                    max-width: 400px;
                    width: 100%;
                    margin: auto;
                }
            }

            @media (max-width: 550px) {
                .qr-header {
                    padding: 22px;
                }

                .qr-header h2 {
                    font-size: 19px;
                }

                .qr-header-icon {
                    width: 60px;
                    height: 60px;
                    min-width: 60px;
                    font-size: 30px;
                }

                .qr-main-card {
                    padding: 20px;
                }

                .qr-image-wrapper img {
                    width: 200px;
                }
            }
        </style>

        {{-- HEADER --}}
        <div class="qr-header">
            <div>
                <h2>QR Code Portal Mahasiswa</h2>
                <p>
                    Kelola QR Code bersama yang digunakan seluruh mahasiswa
                    untuk mengakses Portal Mahasiswa LabCare dengan mudah.
                </p>
            </div>

            <div class="qr-header-icon">
                <i class="fas fa-qrcode"></i>
            </div>
        </div>


        {{-- KONTEN UTAMA --}}
        <div class="qr-main-card">

            <div class="qr-info">

                <h3>QR Code Bersama Mahasiswa</h3>

                <p>
                    QR Code ini merupakan akses bersama bagi seluruh mahasiswa.
                    Mahasiswa cukup memindai QR Code menggunakan kamera HP
                    untuk membuka halaman Portal Mahasiswa LabCare.
                </p>
                 {{-- INFORMASI PERTAMA: QR Code berlaku untuk semua mahasiswa --}}
                <div class="qr-detail">
                    {{-- Ikon yang menggambarkan seluruh mahasiswa --}}
                    <div class="qr-detail-icon">
                        <i class="fas fa-users"></i>
                    </div>

                    <div class="qr-detail-text">
                        <strong>Berlaku untuk Semua Mahasiswa</strong>
                        <span>
                            Satu QR Code dapat digunakan oleh seluruh mahasiswa
                            tanpa perlu membuat QR Code masing-masing.
                        </span>
                    </div>
                </div>
                {{-- INFORMASI KEDUA: Akses melalui smartphone --}}
                <div class="qr-detail">
                    <div class="qr-detail-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    {{-- Keterangan cara mengakses Portal Mahasiswa --}}
                    <div class="qr-detail-text">
                        <strong>Akses Melalui Smartphone</strong>
                        <span>
                            Mahasiswa memindai QR Code melalui kamera HP
                            untuk membuka Portal Mahasiswa.
                        </span>
                    </div>
                </div>
                {{-- INFORMASI KETIGA: Login menggunakan NIM --}}
                <div class="qr-detail">
                    <div class="qr-detail-icon">
                        <i class="fas fa-id-card"></i>
                    </div>

                    <div class="qr-detail-text">
                        <strong>Masuk Menggunakan NIM</strong>
                        <span>
                            Setelah portal terbuka, mahasiswa memasukkan NIM
                            untuk melanjutkan ke halaman masing-masing.
                        </span>
                    </div>
                </div>
                {{-- MENAMPILKAN ALAMAT TUJUAN QR CODE --}}
                <div class="qr-url-box">
                    <small>Alamat tujuan QR Code</small>
                    <span>{{ $url }}</span>
                </div>

            </div>


            {{-- PREVIEW QR CODE --}}
            <div class="qr-preview">

                <div class="qr-preview-label">
                    QR CODE PORTAL MAHASISWA
                </div>
                {{-- Menampilkan gambar QR Code yang telah dibuat oleh Controller --}}
                <div class="qr-image-wrapper">
                    <img src="data:image/png;base64,{{ $qrCode }}" alt="QR Code Portal Mahasiswa LabCare">
                </div>

                <p>
                    Pindai kode ini menggunakan kamera smartphone
                    untuk membuka Portal Mahasiswa.
                </p>
                {{-- Tombol untuk mengunduh QR Code dalam format PNG --}}
                <a href="{{ route('admin.qr-code.download') }}" class="qr-download-btn">
                    <i class="fas fa-download"></i>
                    Unduh QR Code PNG
                </a>

            </div>

        </div>


        {{-- INFORMASI --}}
        <div class="qr-note">

            <div class="qr-note-icon">
                <i class="fas fa-info-circle"></i>
            </div>

            <div>
                <strong>Informasi Penggunaan QR Code</strong>

                <p>
                    QR Code ini hanya berfungsi untuk mengarahkan mahasiswa
                    ke halaman Portal Mahasiswa. QR Code tidak menyimpan NIM
                    atau data pribadi mahasiswa. Setiap mahasiswa tetap harus
                    memasukkan NIM masing-masing untuk masuk ke portal.
                </p>
            </div>

        </div>

    </div>

@endsection
