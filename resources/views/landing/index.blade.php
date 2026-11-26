<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LabCare | Computer Laboratory Management</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary: #7045c5;
            --primary-dark: #513095;
            --primary-light: #f2edfc;
            --dark: #28223a;
            --muted: #777386;
            --white: #ffffff;
            --border: #eeeaf5;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--dark);
            background: white;
        }

        a {
            text-decoration: none;
        }

        /* NAVBAR */

        .navbar {
            height: 82px;
            padding: 0 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(255, 255, 255, .96);
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 1px solid #f1edf7;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .brand-icon {
            width: 45px;
            height: 45px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 13px;
            color: white;
            background: linear-gradient(145deg, #8058d4, #5835a4);
            font-size: 23px;
            font-weight: 800;
            box-shadow: 0 6px 15px #7045c533;
        }

        .brand-name {
            font-size: 23px;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -.8px;
        }

        .brand-subtitle {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.2px;
            color: #9892a6;
            margin-top: 2px;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 32px;
        }

        .nav-menu a {
            font-size: 13px;
            font-weight: 600;
            color: #625d70;
            transition: .3s;
        }

        .nav-menu a:hover {
            color: var(--primary);
        }

        .nav-menu .nav-cta {
            padding: 13px 21px;
            border-radius: 10px;
            color: white;
            background: var(--primary);
            box-shadow: 0 5px 14px #7045c52c;
        }

        .nav-cta:hover {
            background: var(--primary-dark);
            color: white !important;
        }

        /* HERO */

        .hero {
            min-height: 590px;
            padding: 75px 8%;
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            align-items: center;
            gap: 55px;
            overflow: hidden;
            background:
                radial-gradient(circle at 85% 20%, #eee7ff 0, transparent 32%),
                linear-gradient(115deg, #fff 40%, #faf8ff 100%);
        }

        .hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 15px;
            border: 1px solid #e7def8;
            background: #f6f2ff;
            border-radius: 30px;
            color: var(--primary);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .6px;
            margin-bottom: 24px;
        }

        .tag-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #8b65d8;
        }

        .hero h1 {
            font-size: clamp(36px, 4.3vw, 57px);
            line-height: 1.19;
            letter-spacing: -2.4px;
            font-weight: 800;
            max-width: 610px;
        }

        .hero h1 span {
            color: var(--primary);
        }

        .hero-description {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.95;
            max-width: 510px;
            margin: 22px 0 29px;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 13px;
        }

        .btn-primary,
        .btn-secondary {
            padding: 15px 23px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 700;
            transition: .3s;
        }

        .btn-primary {
            color: white;
            background: var(--primary);
            box-shadow: 0 9px 22px #7045c533;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-3px);
        }

        .btn-secondary {
            color: var(--primary);
            background: white;
            border: 1px solid #e7dff4;
        }

        .btn-secondary:hover {
            background: var(--primary-light);
        }

        .hero-note {
            margin-top: 24px;
            color: #918b9d;
            font-size: 11px;
        }

        /* HERO ILLUSTRATION */

        .hero-art {
            min-height: 410px;
            border-radius: 27px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: linear-gradient(145deg, #805bd1, #4f2c96);
            box-shadow: 0 25px 55px #57339a29;
        }

        .art-circle {
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            border: 1px solid #ffffff25;
        }

        .art-circle.second {
            width: 470px;
            height: 470px;
        }

        .art-grid {
            position: absolute;
            inset: 0;
            opacity: .12;
            background-image: radial-gradient(#fff 1px, transparent 1px);
            background-size: 22px 22px;
        }

        .desktop {
            width: 72%;
            position: relative;
            z-index: 2;
        }

        .monitor {
            background: #28233a;
            padding: 9px;
            border: 3px solid #4c4560;
            border-radius: 14px;
            box-shadow: 0 20px 35px #24153e66;
        }

        .monitor-screen {
            height: 195px;
            border-radius: 6px;
            background: linear-gradient(140deg, #fff, #eee7ff);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 10px;
        }

        .screen-symbol {
            width: 75px;
            height: 75px;
            border-radius: 20px;
            background: #eee7ff;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            font-weight: 800;
        }

        .monitor-screen strong {
            font-size: 21px;
            color: var(--primary-dark);
        }

        .monitor-screen small {
            color: #91899e;
            font-size: 9px;
            letter-spacing: 1.4px;
        }

        .monitor-stand {
            width: 19%;
            height: 35px;
            margin: auto;
            background: #29243a;
        }

        .monitor-base {
            width: 43%;
            height: 9px;
            margin: auto;
            border-radius: 10px;
            background: #29243a;
        }

        .floating {
            position: absolute;
            z-index: 3;
            padding: 14px 16px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px #271a4933;
            color: var(--dark);
            font-size: 11px;
            font-weight: 800;
        }

        .floating small {
            display: block;
            font-size: 9px;
            color: #938da0;
            font-weight: 500;
            margin-top: 5px;
        }

        .float-top {
            top: 55px;
            left: 10px;
        }

        .float-bottom {
            right: 10px;
            bottom: 55px;
        }

        /* TRUST STRIP */

        .trust-strip {
            padding: 24px 8%;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            gap: 50px;
            flex-wrap: wrap;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .trust-item strong {
            display: block;
            font-size: 13px;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .trust-item span {
            color: var(--muted);
            font-size: 10px;
        }

        /* GENERAL SECTION */

        .section {
            padding: 85px 8%;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 45px;
        }

        .section-label {
            color: var(--primary);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .section-heading h2 {
            font-size: 31px;
            letter-spacing: -1px;
            margin: 13px 0;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.9;
            max-width: 590px;
            margin: auto;
        }

        /* FEATURES */

        .features {
            background: #faf9fd;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .feature-card {
            padding: 29px 25px;
            border: 1px solid #eeeaf5;
            border-radius: 17px;
            background: white;
            transition: .3s;
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 35px #4c319a12;
            border-color: #ded2f4;
        }

        .feature-icon {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin-bottom: 22px;
        }

        .feature-card h3 {
            font-size: 16px;
            margin-bottom: 12px;
        }

        .feature-card p {
            font-size: 12px;
            color: var(--muted);
            line-height: 1.9;
        }

        /* ABOUT */

        .about {
            display: grid;
            grid-template-columns: .9fr 1.1fr;
            align-items: center;
            gap: 60px;
        }

        .about-visual {
            min-height: 310px;
            border-radius: 22px;
            background: linear-gradient(140deg, #f0eaff, #e4d8fb);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .about-computer {
            font-size: 110px;
            filter: drop-shadow(0 15px 12px #54378a22);
        }

        .about-content .section-label {
            display: block;
            margin-bottom: 13px;
        }

        .about-content h2 {
            font-size: 30px;
            line-height: 1.4;
            margin-bottom: 17px;
        }

        .about-content h2 span {
            color: var(--primary);
        }

        .about-content p {
            color: var(--muted);
            font-size: 13px;
            line-height: 2;
        }

        .about-list {
            margin-top: 22px;
            display: grid;
            gap: 13px;
        }

        .about-list div {
            font-size: 12px;
            font-weight: 700;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .check {
            width: 23px;
            height: 23px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: var(--primary);
            background: var(--primary-light);
        }

        /* STEPS */

        .steps-section {
            background: #faf9fd;
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .step-card {
            background: white;
            padding: 27px 18px;
            border-radius: 16px;
            text-align: center;
            border: 1px solid var(--border);
        }

        .step-number {
            width: 48px;
            height: 48px;
            margin: 0 auto 18px;
            background: var(--primary);
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 800;
        }

        .step-card h3 {
            font-size: 13px;
            margin-bottom: 10px;
        }

        .step-card p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.9;
        }

        /* CTA */

        .cta {
            margin: 80px 8%;
            padding: 55px 25px;
            border-radius: 23px;
            text-align: center;
            color: white;
            background:
                radial-gradient(circle at 90% 10%, #ffffff25, transparent 25%),
                linear-gradient(120deg, #8058d0, #4e2c92);
        }

        .cta h2 {
            font-size: 29px;
            margin-bottom: 14px;
        }

        .cta p {
            font-size: 12px;
            color: #e8defc;
            line-height: 1.9;
            margin-bottom: 24px;
        }

        .cta a {
            display: inline-block;
            background: white;
            color: var(--primary);
            padding: 14px 23px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 800;
            transition: .3s;
        }

        .cta a:hover {
            transform: translateY(-3px);
        }

        /* FOOTER */

        footer {
            background: #272137;
            padding: 35px 8%;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        footer .brand-name {
            color: white;
        }

        footer .brand-subtitle {
            color: #bcb3cc;
        }

        footer p {
            font-size: 10px;
            color: #bcb3cc;
            line-height: 1.8;
        }

        /* RESPONSIVE */

        @media(max-width: 950px) {
            .hero {
                grid-template-columns: 1fr;
            }

            .hero-art {
                min-height: 360px;
            }

            .about {
                grid-template-columns: 1fr;
            }

            .feature-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .steps {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 650px) {
            .navbar {
                height: 72px;
                padding: 0 5%;
            }

            .nav-menu {
                gap: 10px;
            }

            .nav-menu a:not(.nav-cta) {
                display: none;
            }

            .nav-menu .nav-cta {
                padding: 11px 13px;
                font-size: 10px;
            }

            .brand-name {
                font-size: 20px;
            }

            .hero {
                padding: 55px 6%;
                gap: 35px;
            }

            .hero h1 {
                font-size: 38px;
                letter-spacing: -1.7px;
            }

            .hero-art {
                min-height: 300px;
            }

            .monitor-screen {
                height: 145px;
            }

            .section {
                padding: 65px 6%;
            }

            .section-heading h2 {
                font-size: 25px;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }

            .steps {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .step-card {
                padding: 20px 12px;
            }

            .trust-strip {
                gap: 25px;
            }

            .about-content h2 {
                font-size: 25px;
            }

            .cta {
                margin: 55px 5%;
                padding: 40px 20px;
            }

            .cta h2 {
                font-size: 23px;
            }

            footer {
                justify-content: center;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">

        <a href="#beranda" class="brand">
            <div class="brand-icon">L</div>
            <div>
                <div class="brand-name">LabCare</div>
                <div class="brand-subtitle">COMPUTER LAB MANAGEMENT</div>
            </div>
        </a>

        <nav class="nav-menu">
            <a href="#beranda">Beranda</a>
            <a href="#tentang">Tentang</a>
            <a href="#layanan">Layanan</a>
            <a href="#panduan">Panduan</a>
            <a href="#panduan" class="nav-cta">Portal Mahasiswa ↗</a>
        </nav>

    </header>


    <!-- HERO SECTION -->
    <section class="hero" id="beranda">

        <div class="hero-content">

            <div class="hero-tag">
                <span class="tag-dot"></span>
                SISTEM INFORMASI LABORATORIUM KOMPUTER
            </div>

            <h1>
                Kelola Peralatan
                Laboratorium dengan
                <span>Lebih Mudah.</span>
            </h1>

            <p class="hero-description">
                Selamat datang di LabCare, platform digital yang
                memudahkan mahasiswa dalam melakukan peminjaman,
                pengembalian, dan melihat informasi ketersediaan
                peralatan Laboratorium Komputer.
            </p>

            <div class="hero-actions">
                <a href="#panduan" class="btn-primary">
                    Mulai Sekarang <span>→</span>
                </a>

                <a href="#tentang" class="btn-secondary">
                    Kenali LabCare
                </a>
            </div>

            <div class="hero-note">
                ✦ Praktis &nbsp; ✦ Terorganisir &nbsp; ✦ Berbasis Web
            </div>

        </div>


        <!-- ILUSTRASI KOMPUTER -->
        <div class="hero-art">

            <div class="art-grid"></div>
            <div class="art-circle"></div>
            <div class="art-circle second"></div>

            <div class="floating float-top">
                ✓ Digital Management
                <small>Pengelolaan alat lebih praktis</small>
            </div>

            <div class="desktop">

                <div class="monitor">
                    <div class="monitor-screen">
                        <div class="screen-symbol">L</div>
                        <strong>LabCare</strong>
                        <small>COMPUTER LABORATORY</small>
                    </div>
                </div>

                <div class="monitor-stand"></div>
                <div class="monitor-base"></div>

            </div>

            <div class="floating float-bottom">
                ◈ Smart Laboratory
                <small>One platform for laboratory</small>
            </div>

        </div>

    </section>


    <!-- INFORMASI -->
    <section class="trust-strip">

        <div class="trust-item">
            <strong>Computer Laboratory</strong>
            <span>Fokus pada peralatan komputer</span>
        </div>

        <div class="trust-item">
            <strong>QR Code Access</strong>
            <span>Akses portal mahasiswa</span>
        </div>

        <div class="trust-item">
            <strong>Digital System</strong>
            <span>Pengelolaan berbasis web</span>
        </div>

    </section>


    <!-- TENTANG LABCARE -->
    <section class="section about" id="tentang">

        <div class="about-visual">
            <div class="about-computer">🖥️</div>
        </div>

        <div class="about-content">

            <span class="section-label">TENTANG LABCARE</span>

            <h2>
                Mengenal Sistem
                <span>LabCare</span>
            </h2>

            <p>
                LabCare merupakan sistem informasi berbasis web
                yang dirancang untuk membantu pengelolaan
                peminjaman, pengembalian, dan data peralatan
                Laboratorium Komputer.

                Melalui sistem ini, proses administrasi
                laboratorium menjadi lebih mudah, terstruktur,
                dan efisien.
            </p>

            <div class="about-list">

                <div>
                    <span class="check">✓</span>
                    Pengelolaan data peralatan laboratorium
                </div>

                <div>
                    <span class="check">✓</span>
                    Pencatatan peminjaman dan pengembalian
                </div>

                <div>
                    <span class="check">✓</span>
                    Akses mahasiswa melalui QR Code
                </div>

            </div>

        </div>

    </section>


    <!-- LAYANAN -->
    <section class="section features" id="layanan">

        <div class="section-heading">
            <span class="section-label">LAYANAN LABCARE</span>

            <h2>Fasilitas yang Tersedia</h2>

            <p>
                LabCare menyediakan beberapa layanan utama
                untuk mendukung aktivitas penggunaan
                peralatan Laboratorium Komputer.
            </p>
        </div>


        <div class="feature-grid">

            <div class="feature-card">
                <div class="feature-icon">💻</div>

                <h3>Peminjaman Alat</h3>

                <p>
                    Mahasiswa dapat mengajukan permohonan
                    peminjaman peralatan laboratorium
                    melalui portal LabCare.
                </p>
            </div>


            <div class="feature-card">
                <div class="feature-icon">↩️</div>

                <h3>Pengembalian Alat</h3>

                <p>
                    Mempermudah proses pencatatan
                    pengembalian peralatan yang telah
                    selesai digunakan.
                </p>
            </div>


            <div class="feature-card">
                <div class="feature-icon">📦</div>

                <h3>Informasi Peralatan</h3>

                <p>
                    Membantu mahasiswa melihat informasi
                    peralatan dan mengetahui ketersediaan
                    stok alat laboratorium.
                </p>
            </div>

        </div>

    </section>


    <!-- PANDUAN -->
    <section class="section steps-section" id="panduan">

        <div class="section-heading">

            <span class="section-label">PANDUAN PENGGUNAAN</span>

            <h2>Bagaimana Cara Menggunakan LabCare?</h2>

            <p>
                Ikuti langkah-langkah berikut untuk mulai
                menggunakan layanan Laboratorium Komputer.
            </p>

        </div>


        <div class="steps">

            <div class="step-card">
                <div class="step-number">01</div>

                <h3>Buka Website</h3>

                <p>
                    Akses halaman LabCare menggunakan
                    smartphone atau komputer.
                </p>
            </div>


            <div class="step-card">
                <div class="step-number">02</div>

                <h3>Scan QR Code</h3>

                <p>
                    Pindai QR Code yang tersedia
                    di Laboratorium Komputer.
                </p>
            </div>


            <div class="step-card">
                <div class="step-number">03</div>

                <h3>Masukkan NIM</h3>

                <p>
                    Masukkan NIM untuk mengidentifikasi
                    data mahasiswa.
                </p>
            </div>


            <div class="step-card">
                <div class="step-number">04</div>

                <h3>Gunakan Layanan</h3>

                <p>
                    Pilih layanan peminjaman atau
                    pengembalian peralatan.
                </p>
            </div>

        </div>

    </section>


    <!-- CALL TO ACTION -->
    <section class="cta">

        <h2>Mulai Gunakan Layanan LabCare</h2>

        <p>
            Akses layanan peminjaman dan pengembalian
            peralatan Laboratorium Komputer dengan mudah
            melalui sistem LabCare.
        </p>

        <a href="#panduan">
            Masuk Portal Mahasiswa →
        </a>

    </section>


    <!-- FOOTER -->
    <footer>

        <a href="#beranda" class="brand">

            <div class="brand-icon">L</div>

            <div>
                <div class="brand-name">LabCare</div>

                <div class="brand-subtitle">
                    COMPUTER LAB MANAGEMENT
                </div>
            </div>

        </a>

        <p>
            Sistem Informasi Peminjaman, Pengembalian,
            dan Pengelolaan Alat Laboratorium Komputer.
            <br>
            © 2026 LabCare. All Rights Reserved.
        </p>

    </footer>

</body>

</html>
