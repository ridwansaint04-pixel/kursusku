<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KursusKu</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #f3f6fa;
            font-family: Arial, sans-serif;
            color: #26354a;
        }

        /* NAVIGASI */
        .navbar {
            background: #101c32;
            padding: 18px 6%;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 28px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .navbar a:hover {
            color: #d6b574;
        }

        .navbar .register-nav {
            background: #087f70;
            padding: 11px 20px;
            border-radius: 6px;
        }

        /* LOGIN */
        .main-container {
            min-height: calc(100vh - 65px);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 35px 15px;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            padding: 35px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0,0,0,.06);
        }

        h2 {
            color: #101c32;
            margin: 0 0 8px;
        }

        .subtitle {
            color: #718096;
            font-size: 14px;
            margin-bottom: 28px;
        }

        label {
            display: block;
            margin: 15px 0 8px;
            font-weight: bold;
            font-size: 14px;
        }

        input[type="email"],
        input[type="password"],
        input[type="text"] {
            width: 100%;
            padding: 13px;
            border: 1px solid #d5dce5;
            border-radius: 7px;
            outline: none;
        }

        input:focus {
            border-color: #087f70;
        }

        .password-box {
            display: flex;
            gap: 8px;
        }

        .password-box input {
            flex: 1;
            min-width: 0;
        }

        .show-btn {
            border: 1px solid #d5dce5;
            background: #f3f6fa;
            color: #087f70;
            padding: 0 13px;
            border-radius: 7px;
            cursor: pointer;
        }

        .remember-row {
            display: flex;
            align-items: center;
            margin: 18px 0;
            font-size: 13px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .remember label {
            margin: 0;
            font-weight: normal;
        }

        /* LUPA PASSWORD */
        .forgot-password {
            text-align: right;
            margin-top: 12px;
        }

        .forgot-password a {
            color: #087f70;
            text-decoration: none;
            font-size: 13px;
        }

        .forgot-password a:hover {
            text-decoration: underline;
        }

        .login-btn {
            width: 100%;
            padding: 14px;
            background: #087f70;
            color: white;
            border: none;
            border-radius: 7px;
            font-weight: bold;
            cursor: pointer;
        }

        .login-btn:hover {
            background: #06685d;
        }

        .register-text,
        .back-home {
            text-align: center;
            font-size: 13px;
            margin-top: 20px;
        }

        .register-text a,
        .back-home a {
            color: #087f70;
            text-decoration: none;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .success {
            color: #087f70;
            font-size: 13px;
            margin-bottom: 12px;
        }

        @media (max-width: 500px) {
            .navbar {
                gap: 14px;
                padding: 16px 12px;
            }

            .navbar a {
                font-size: 12px;
            }

            .login-card {
                padding: 25px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVIGASI -->
    <nav class="navbar">

        <a href="{{ route('home') }}">
            Beranda
        </a>

        <a href="{{ route('enrollment.visitor') }}">
            Pendaftaran
        </a>

        <a href="{{ route('login') }}">
            Login
        </a>

        <a href="{{ route('enrollment.visitor') }}"
           class="register-nav">
            Daftar
        </a>

    </nav>

    <!-- FORM LOGIN -->
    <main class="main-container">

        <div class="login-card">

            <h2>Selamat datang 👋</h2>

            <p class="subtitle">
                Masuk dengan email untuk melanjutkan.
            </p>

            @if (session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST"
                  action="{{ route('login.process') }}">

                @csrf

                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    required
                >

                <label>Password</label>

                <div class="password-box">

                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Masukkan password"
                        required
                    >

                    <button
                        type="button"
                        class="show-btn"
                        onclick="togglePassword()"
                    >
                        Lihat
                    </button>

                </div>

                <!-- LUPA PASSWORD -->
                <div class="forgot-password">
                    <a href="{{ route('password.request') }}">
                        Lupa Password?
                    </a>
                </div>

                <div class="remember-row">

                    <div class="remember">

                        <input
                            type="checkbox"
                            name="remember"
                            id="remember"
                        >

                        <label for="remember">
                            Ingat saya
                        </label>

                    </div>

                </div>

                <button type="submit" class="login-btn">
                    Masuk
                </button>

            </form>

            <div class="register-text">

                Belum punya akun?

                <a href="{{ route('enrollment.visitor') }}">
                    Daftar sekarang
                </a>

            </div>

            <div class="back-home">

                <a href="{{ route('home') }}">
                    ← Kembali ke Beranda
                </a>

            </div>

        </div>

    </main>

    <script>
        function togglePassword() {

            const password = document.getElementById('password');
            const button = document.querySelector('.show-btn');

            if (password.type === 'password') {

                password.type = 'text';
                button.textContent = 'Sembunyikan';

            } else {

                password.type = 'password';
                button.textContent = 'Lihat';

            }

        }
    </script>

</body>
</html>