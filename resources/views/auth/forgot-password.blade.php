<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - KursusKu</title>

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f3f6fa;
            font-family: Arial, sans-serif;
        }

        .card {
            width: 90%;
            max-width: 420px;
            padding: 35px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,.08);
        }

        h2 { color: #101c32; }

        input {
            width: 100%;
            box-sizing: border-box;
            padding: 13px;
            margin: 15px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        button {
            width: 100%;
            padding: 13px;
            background: #087f70;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #087f70;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Lupa Password?</h2>

    <p>Masukkan email akun Anda untuk meminta tautan reset password.</p>

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <input
            type="email"
            name="email"
            placeholder="Masukkan email terdaftar"
            value="{{ old('email') }}"
            required
        >

        @error('email')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <button type="submit">Kirim Tautan Reset</button>
    </form>

    <a href="{{ route('login') }}">Kembali ke Login</a>
</div>

</body>
</html>