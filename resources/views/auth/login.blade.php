<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Masuk · StudentPlan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            display: grid;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            place-items: center;
            background: #f5f7f4;
            color: #202729;
            font: 14px 'DM Sans', sans-serif;
        }

        .card {
            width: min(430px, 100%);
            padding: 34px;
            border: 1px solid #e7ebe6;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 16px 50px #2544310d;
        }

        .brand {
            font: 800 24px Manrope;
            letter-spacing: -1px;
        }

        .brand span,
        .link a {
            color: #497a66;
        }

        .sub {
            margin-top: 4px;
            color: #84908e;
            font-size: 12px;
        }

        .intro {
            margin: 34px 0 22px;
        }

        .intro h1 {
            margin: 0 0 8px;
            font: 700 25px Manrope;
        }

        .intro p {
            margin: 0;
            color: #84908e;
        }

        .field {
            margin: 14px 0;
        }

        .field label {
            display: block;
            margin-bottom: 7px;
            font-size: 12px;
            font-weight: 700;
        }

        .field input {
            width: 100%;
            padding: 12px;
            border: 1px solid #e1e7e1;
            border-radius: 10px;
            font: inherit;
        }

        .field input:focus {
            outline: 2px solid #c8ddce;
            border-color: #497a66;
        }

        .password-control {
            position: relative;
        }

        .password-control input {
            padding-right: 88px;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 9px;
            padding: 6px 8px;
            transform: translateY(-50%);
            border: 0;
            border-radius: 7px;
            background: transparent;
            color: #497a66;
            font: 700 12px 'DM Sans', sans-serif;
            cursor: pointer;
        }

        .password-toggle:focus-visible {
            outline: 2px solid #c8ddce;
        }

        .submit {
            width: 100%;
            margin-top: 8px;
            padding: 13px;
            border: 0;
            border-radius: 10px;
            background: #497a66;
            color: white;
            font-weight: 700;
            cursor: pointer;
        }

        .link {
            margin-top: 20px;
            color: #77827d;
            font-size: 12px;
            text-align: center;
        }

        .link a {
            font-weight: 700;
        }

        .error {
            margin-top: 5px;
            color: #ae5144;
            font-size: 12px;
        }

        .flash {
            margin-top: 18px;
            padding: 10px;
            border-radius: 9px;
            background: #e8f3ea;
            color: #427455;
        }
    </style>
</head>
<body>
    <main class="card">
        <div class="brand">student<span>plan</span></div>
        <div class="sub">ruang kecil untuk rencana besarmu</div>

        <div class="intro">
            <h1>Senang melihatmu lagi</h1>
            <p>Masuk untuk melihat semua rencanamu.</p>
        </div>

        @if (session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
                @error('email')<div class="error">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label for="password">Kata sandi</label>
                <div class="password-control">
                    <input id="password" name="password" type="password" autocomplete="current-password" required>
                    <button
                        class="password-toggle"
                        type="button"
                        data-password-toggle="password"
                        aria-controls="password"
                        aria-label="Tampilkan kata sandi"
                        aria-pressed="false"
                    >Lihat</button>
                </div>
                @error('password')<div class="error">{{ $message }}</div>@enderror
            </div>

            <label style="font-size:12px;color:#77827d">
                <input type="checkbox" name="remember"> Ingat saya
            </label>
            <button class="submit" type="submit">Masuk</button>
        </form>

        <div class="link">Belum punya akun? <a href="{{ route('register') }}">Daftar gratis</a></div>
    </main>
    <script src="{{ asset('js/password-toggle.js') }}" defer></script>
</body>
</html>