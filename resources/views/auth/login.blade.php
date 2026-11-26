
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LabCare</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f7f5fc;
            color: #29233c;
            min-height: 100vh;
        }

        .container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .login-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            max-width: 1000px;
            width: 100%;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(60, 35, 100, 0.10);
        }

        .left-panel {
            background: linear-gradient(145deg, #6d42c7, #4f2b9e);
            color: white;
            padding: 55px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 55px;
        }

        .logo span {
            display: block;
            font-size: 10px;
            letter-spacing: 2px;
            margin-top: 6px;
            font-weight: normal;
        }

        .left-panel h1 {
            font-size: 36px;
            line-height: 1.3;
            margin-bottom: 20px;
        }

        .left-panel h1 span {
            color: #e0d2ff;
        }

        .left-panel p {
            font-size: 14px;
            line-height: 1.9;
            color: #eee6ff;
        }

        .features {
            margin-top: 35px;
            display: grid;
            gap: 15px;
        }

        .feature {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 15px;
            border-radius: 12px;
            font-size: 13px;
        }

        .right-panel {
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 35px;
        }

        .brand-icon {
            width: 45px;
            height: 45px;
            border-radius: 13px;
            background: #6d42c7;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
        }

        .brand h2 {
            font-size: 23px;
            color: #4f2b9e;
        }

        .brand small {
            display: block;
            font-size: 9px;
            letter-spacing: 1px;
            color: #888197;
            margin-top: 4px;
        }

        .right-panel h1 {
            font-size: 27px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #898398;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        .form-group input {
            width: 100%;
            padding: 14px;
            border: 1px solid #e3deed;
            border-radius: 10px;
            font-size: 13px;
            outline: none;
        }

        .form-group input:focus {
            border-color: #6d42c7;
            box-shadow: 0 0 0 3px rgba(109, 66, 199, 0.10);
        }

        .password-box {
            display: flex;
            gap: 8px;
        }

        .password-box input {
            flex: 1;
            min-width: 0;
        }

        .password-box button {
            padding: 0 10px;
            border: 1px solid #e3deed;
            background: white;
            border-radius: 10px;
            color: #6d42c7;
            cursor: pointer;
            font-size: 11px;
        }

        .login-button {
            width: 100%;
            padding: 15px;
            background: #6d42c7;
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 5px;
        }

        .login-button:hover {
            background: #4f2b9e;
        }

        .error-message {
            background: #fff0f0;
            color: #b42332;
            padding: 12px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 20px;
            line-height: 1.7;
        }

        .footer {
            text-align: center;
            font-size: 10px;
            color: #9992a8;
            line-height: 1.8;
            margin-top: 25px;
        }

        @media (max-width: 750px) {
            .container {
                padding: 15px;
            }

            .login-wrapper {
                grid-template-columns: 1fr;
            }

            .left-panel {
                padding: 30px 25px;
            }

            .logo {
                margin-bottom: 25px;
            }

            .left-panel h1 {
                font-size: 28px;
            }

            .features {
                grid-template-columns: 1fr;
                margin-top: 20px;
            }

            .right-panel {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="login-wrapper">

            <section class="left-panel">
                <div class="logo">
                    ✦ LabCare
                    <span>LABORATORY EQUIPMENT SYSTEM</span>
                </div>

                <h1>
                    Kelola alat lab,
                    <span>lebih mudah.</span>
                </h1>

                <p>
                    Sistem informasi untuk mengelola inventaris,
                    peminjaman, dan pengembalian alat laboratorium
                    kampus dengan proses yang lebih tertata.
                </p>

                <div class="features">
                    <div class="feature">
                        ⚒ &nbsp; Pengelolaan data alat laboratorium
                    </div>

                    <div class="feature">
                        ⇄ &nbsp; Pencatatan peminjaman alat
                    </div>

                    <div class="feature">
                        ✓ &nbsp; Pemantauan pengembalian alat
                    </div>
                </div>
            </section>

            <section class="right-panel">
                <div class="brand">
                    <div class="brand-icon">✦</div>
                    <div>
                        <h2>LabCare</h2>
                        <small>LABORATORY EQUIPMENT SYSTEM</small>
                    </div>
                </div>

                <h1>Selamat datang kembali!</h1>

                <p class="subtitle">
                    Silakan masuk menggunakan akun Admin
                    atau Petugas yang sudah terdaftar.
                </p>

                @if ($errors->any())
                    <div class="error-message">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group">
                        <label for="email">EMAIL</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nama@kampus.ac.id"
                            autocomplete="username"
                            required
                            autofocus
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">PASSWORD</label>

                        <div class="password-box">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                id="togglePassword"
                            >
                                Tampilkan
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="login-button">
                        Masuk ke Dashboard &rarr;
                    </button>
                </form>

                <div class="footer">
                    Akses khusus Admin dan Petugas laboratorium.<br>
                    &copy; 2026 LabCare · Sistem Informasi Laboratorium
                </div>
            </section>

        </div>
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');

        togglePassword.addEventListener('click', function () {
            if (password.type === 'password') {
                password.type = 'text';
                togglePassword.textContent = 'Sembunyikan';
            } else {
                password.type = 'password';
                togglePassword.textContent = 'Tampilkan';
            }
        });
    </script>
</body>
</html>
