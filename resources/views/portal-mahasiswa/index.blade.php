<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Mahasiswa | LabCare</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: #f5f6fb;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
            color: #20213a;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1120px;
            min-height: 650px;
            background: #fff;
            display: grid;
            grid-template-columns: 1.08fr 0.92fr;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(39, 24, 91, 0.12);
        }

        /* LEFT PANEL */

        .left-panel {
            position: relative;
            overflow: hidden;
            padding: 42px;
            background: linear-gradient(145deg, #32116f, #5726a8 55%, #7746d5);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .left-panel::before {
            content: "";
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.055);
            top: -170px;
            right: -130px;
        }

        .left-panel::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.045);
            bottom: -140px;
            left: -120px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
            position: relative;
            z-index: 2;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            background: white;
            color: #5726a8;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-icon svg {
            width: 28px;
            height: 28px;
        }

        .brand-name {
            font-family: 'Poppins', sans-serif;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -0.8px;
        }

        .brand-subtitle {
            font-size: 10px;
            color: #ded1fa;
            margin-top: 2px;
            letter-spacing: 1.3px;
            text-transform: uppercase;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            margin-top: 35px;
        }

        .hero-tag {
            display: inline-block;
            padding: 9px 14px;
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: #eee7ff;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1px;
            margin-bottom: 22px;
        }

        .hero-content h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 35px;
            line-height: 1.35;
            font-weight: 700;
            letter-spacing: -1px;
            max-width: 450px;
        }

        .hero-content h1 span {
            color: #d8c4ff;
        }

        .hero-content p {
            color: #e0d5f7;
            font-size: 13px;
            line-height: 1.9;
            max-width: 390px;
            margin-top: 17px;
        }

        /* COMPUTER ILLUSTRATION */

        .illustration {
            position: relative;
            z-index: 2;
            height: 225px;
            margin: 25px 0 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .illustration-glow {
            position: absolute;
            width: 280px;
            height: 160px;
            background: rgba(190, 151, 255, 0.18);
            filter: blur(45px);
            border-radius: 50%;
        }

        .computer {
            position: relative;
            z-index: 2;
            width: 280px;
        }

        .monitor {
            width: 245px;
            height: 155px;
            margin: auto;
            background: #e8e9f4;
            border: 8px solid #242039;
            border-radius: 12px;
            padding: 8px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.22);
        }

        .screen {
            width: 100%;
            height: 100%;
            border-radius: 4px;
            background: linear-gradient(140deg, #e9ddff, #b99bea);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 8px;
        }

        .screen-logo {
            width: 45px;
            height: 45px;
            border-radius: 13px;
            background: #5826a8;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 22px;
            font-weight: 800;
        }

        .screen-line {
            height: 5px;
            width: 75px;
            border-radius: 10px;
            background: #9670ce;
        }

        .monitor-neck {
            height: 24px;
            width: 35px;
            margin: auto;
            background: #25213b;
        }

        .monitor-base {
            height: 9px;
            width: 95px;
            margin: auto;
            background: #25213b;
            border-radius: 10px 10px 4px 4px;
        }

        .keyboard {
            width: 200px;
            height: 13px;
            margin: 10px auto 0;
            background: #d9d8e8;
            border-radius: 5px;
            transform: perspective(50px) rotateX(8deg);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }

        .floating-device {
            position: absolute;
            background: rgba(255, 255, 255, 0.13);
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border-radius: 13px;
            padding: 12px;
            color: white;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
        }

        .floating-device svg {
            width: 25px;
            height: 25px;
        }

        .device-router {
            right: 18px;
            top: 25px;
        }

        .device-network {
            left: 5px;
            bottom: 20px;
        }

        .left-footer {
            position: relative;
            z-index: 2;
            border-top: 1px solid rgba(255, 255, 255, 0.18);
            padding-top: 19px;
            color: #d9cafa;
            font-size: 10px;
            line-height: 1.8;
        }

        .left-footer strong {
            color: white;
            font-size: 11px;
        }

        /* RIGHT PANEL */

        .right-panel {
            padding: 55px 55px 35px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .welcome-label {
            color: #7745cb;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.8px;
            margin-bottom: 13px;
        }

        .form-heading {
            font-family: 'Poppins', sans-serif;
            font-size: 29px;
            font-weight: 700;
            color: #27213c;
            letter-spacing: -0.8px;
        }

        .form-description {
            color: #858398;
            font-size: 12px;
            line-height: 1.8;
            margin-top: 10px;
            margin-bottom: 35px;
        }

        .alert {
            padding: 13px 15px;
            border-radius: 10px;
            font-size: 12px;
            margin-bottom: 18px;
            line-height: 1.6;
        }

        .alert-error {
            background: #fff0f0;
            color: #c03939;
            border: 1px solid #ffdada;
        }

        .alert-success {
            background: #edfff5;
            color: #16844c;
            border: 1px solid #c9f3da;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #39344c;
            margin-bottom: 10px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper svg {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            width: 19px;
            height: 19px;
            color: #9276be;
        }

        .form-group input {
            width: 100%;
            height: 54px;
            padding: 0 16px 0 48px;
            border: 1px solid #e7e3ef;
            border-radius: 11px;
            outline: none;
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            color: #302b42;
            background: #fbfaff;
            transition: 0.25s;
        }

        .form-group input::placeholder {
            color: #b1adbd;
        }

        .form-group input:focus {
            border-color: #8654d2;
            background: white;
            box-shadow: 0 0 0 4px rgba(134, 84, 210, 0.09);
        }

        .input-hint {
            font-size: 10px;
            color: #9692a3;
            margin-top: 9px;
        }

        .btn-login {
            width: 100%;
            height: 54px;
            border: none;
            border-radius: 11px;
            background: linear-gradient(100deg, #5423a1, #7846d1);
            color: white;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(105, 55, 181, 0.2);
            transition: 0.25s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(105, 55, 181, 0.28);
        }

        .btn-login svg {
            width: 17px;
            height: 17px;
        }

        .security-note {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-top: 25px;
            padding: 13px;
            border-radius: 10px;
            background: #f7f4fc;
            color: #777187;
            font-size: 10px;
            line-height: 1.6;
        }

        .security-note svg {
            width: 19px;
            height: 19px;
            color: #8051c4;
            flex-shrink: 0;
        }

        .right-footer {
            text-align: center;
            color: #aaa6b5;
            font-size: 10px;
            margin-top: 35px;
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {
            body {
                padding: 20px;
            }

            .login-wrapper {
                max-width: 520px;
                grid-template-columns: 1fr;
            }

            .left-panel {
                min-height: 470px;
                padding: 30px;
            }

            .hero-content {
                margin-top: 35px;
            }

            .hero-content h1 {
                font-size: 29px;
            }

            .illustration {
                height: 180px;
                margin: 10px 0;
            }

            .computer {
                transform: scale(0.82);
            }

            .right-panel {
                padding: 40px 35px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 12px;
            }

            .login-wrapper {
                border-radius: 18px;
            }

            .left-panel {
                padding: 25px 22px;
                min-height: 420px;
            }

            .brand-name {
                font-size: 20px;
            }

            .hero-content h1 {
                font-size: 25px;
            }

            .hero-content p {
                font-size: 11px;
            }

            .illustration {
                height: 155px;
            }

            .device-router {
                right: 0;
            }

            .device-network {
                left: 0;
            }

            .right-panel {
                padding: 35px 23px;
            }

            .form-heading {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <div class="login-wrapper">

        <!-- PANEL KIRI -->
        <section class="left-panel">

            <div class="brand">
                <div class="brand-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="13" rx="2" />
                        <path d="M8 21h8M12 17v4M7 8h10M7 12h6" />
                    </svg>
                </div>

                <div>
                    <div class="brand-name">LabCare</div>
                    <div class="brand-subtitle">Laboratory Equipment System</div>
                </div>
            </div>

            <div class="hero-content">

                <div class="hero-tag">
                    STUDENT PORTAL
                </div>

                <h1>
                    Selamat Datang di
                    <span>Portal Mahasiswa</span>
                </h1>

                <p>
                    Akses layanan peminjaman dan pengembalian
                    peralatan laboratorium dengan mudah,
                    cepat, dan terorganisir.
                </p>

            </div>

            <!-- ILUSTRASI KOMPUTER -->
            <div class="illustration">

                <div class="illustration-glow"></div>

                <div class="floating-device device-router">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="12" width="18" height="8" rx="2" />
                        <path d="M7 12V5M17 12V5M5 16h.01M9 16h.01M13 16h.01M17 16h.01" />
                    </svg>
                </div>

                <div class="floating-device device-network">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="8" y="2" width="8" height="6" rx="1" />
                        <rect x="2" y="16" width="8" height="6" rx="1" />
                        <rect x="14" y="16" width="8" height="6" rx="1" />
                        <path d="M12 8v4M6 16v-4h12v4" />
                    </svg>
                </div>

                <div class="computer">
                    <div class="monitor">
                        <div class="screen">
                            <div class="screen-logo">L</div>
                            <div class="screen-line"></div>
                            <div class="screen-line" style="width:48px"></div>
                        </div>
                    </div>
                    <div class="monitor-neck"></div>
                    <div class="monitor-base"></div>
                    <div class="keyboard"></div>
                </div>

            </div>

            <div class="left-footer">
                <strong>Jurusan Teknologi Informasi dan Komputer</strong><br>
                Politeknik Negeri Lhokseumawe
            </div>

        </section>


        <!-- PANEL KANAN -->
        <section class="right-panel">

            <div class="welcome-label">
                LABCARE STUDENT ACCESS
            </div>

            <h2 class="form-heading">
                Masuk ke Portal
            </h2>

            <p class="form-description">
                Silakan masukkan Nomor Induk Mahasiswa (NIM)
                untuk mengakses layanan LabCare.
            </p>

            @if (session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('portal.mahasiswa.login') }}" method="POST">
                @csrf

                <div class="form-group">

                    <label for="nim">Nomor Induk Mahasiswa (NIM)</label>

                    <div class="input-wrapper">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="16" rx="2" />
                            <circle cx="9" cy="10" r="2" />
                            <path d="M6 16c.5-2 5.5-2 6 0M14 9h4M14 13h4" />
                        </svg>

                        <input type="text" id="nim" name="nim" placeholder="Masukkan NIM kamu"
                            value="{{ old('nim') }}" autocomplete="username" required>
                    </div>

                    <div class="input-hint">
                        Masukkan NIM sesuai data mahasiswa yang terdaftar.
                    </div>

                </div>

                <button type="submit" class="btn-login">
                    Masuk ke Portal

                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </button>

            </form>

            <div class="security-note">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <rect x="4" y="10" width="16" height="11" rx="2" />
                    <path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3" />
                </svg>

                <span>
                    Gunakan NIM milik sendiri untuk mengakses
                    layanan peminjaman laboratorium.
                </span>
            </div>

            <div class="right-footer">
                © {{ date('Y') }} LabCare. Laboratory Equipment Management System.
            </div>

        </section>

    </div>

</body>

</html>
