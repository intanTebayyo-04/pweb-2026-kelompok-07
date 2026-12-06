
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | PresensiQ</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: #F7F9FC;
            font-family: 'Inter', sans-serif;
            color: #202B3C;
        }

        .login-container {
            width: 100%;
            max-width: 440px;
            padding: 42px;
            background: #FFFFFF;
            border: 1px solid #E5EAF1;
            border-radius: 18px;
            box-shadow: 0 12px 40px rgba(24, 59, 102, 0.08);
        }

        .brand {
            text-align: center;
            margin-bottom: 32px;
        }

        .brand-icon {
            width: 58px;
            height: 58px;
            margin: 0 auto 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #EAF2FB;
            border-radius: 16px;
            color: #3478C8;
            font-size: 27px;
            font-weight: 700;
        }

        .brand h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 27px;
            color: #183B66;
        }

        .brand p {
            margin-top: 7px;
            font-size: 13px;
            color: #718096;
        }

        .form-title {
            margin-bottom: 24px;
        }

        .form-title h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 20px;
            color: #202B3C;
        }

        .form-title p {
            margin-top: 6px;
            font-size: 13px;
            color: #718096;
        }

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #DCE3EC;
            border-radius: 9px;
            outline: none;
            font-family: inherit;
            font-size: 14px;
            transition: 0.2s;
        }

        input:focus {
            border-color: #3478C8;
            box-shadow: 0 0 0 3px rgba(52, 120, 200, 0.12);
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 4px 0 23px;
            font-size: 13px;
            color: #526174;
        }

        .remember input {
            accent-color: #3478C8;
        }

        .login-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 9px;
            background: #3478C8;
            color: white;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .login-button:hover {
            background: #285F9F;
        }

        .error-message {
            padding: 12px 14px;
            margin-bottom: 18px;
            border-radius: 8px;
            background: #FDECEC;
            color: #B42318;
            font-size: 13px;
        }

        .footer {
            margin-top: 28px;
            text-align: center;
            color: #8994A3;
            font-size: 11px;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 30px 23px;
            }
        }
    </style>
</head>

<body>
    <main class="login-container">
        <div class="brand">
            <div class="brand-icon">P</div>
            <h1>PresensiQ</h1>
            <p>Sistem Informasi Presensi Praktikum</p>
        </div>

        <div class="form-title">
            <h2>Selamat Datang</h2>
            <p>Silakan masuk menggunakan akun Anda.</p>
        </div>

        @if ($errors->any())
            <div class="error-message">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <label class="remember">
                <input type="checkbox" name="remember" value="1">
                Ingat saya
            </label>

            <button type="submit" class="login-button">
                Masuk ke Sistem
            </button>
        </form>

        <div class="footer">
            &copy; {{ date('Y') }} PresensiQ. All rights reserved.
        </div>
    </main>
</body>
</html>
