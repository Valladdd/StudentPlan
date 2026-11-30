<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit profil · StudentPlan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
</head>
<body>
    <main class="wrap">
        <header class="top">
            <div class="brand">student<span>plan</span></div>
            <a class="back" href="{{ route('activities.index') }}">← Kembali ke jadwal</a>
        </header>

        <section class="card">
            <h1>Profil akun</h1>
            <p class="intro">Perbarui nama dan informasi yang ingin ditampilkan pada akunmu.</p>

            @if (session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                <div class="grid">
                    <div class="field">
                        <label for="name">Nama *</label>
                        <input id="name" name="name" value="{{ old('name', $user->name) }}" autocomplete="name" maxlength="100" required>
                        @error('name')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="field">
                        <label for="email">Email *</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" autocomplete="email" maxlength="255" required>
                        @error('email')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="field">
                        <label for="phone">Nomor telepon</label>
                        <input id="phone" name="phone" type="tel" value="{{ old('phone', $user->phone) }}" autocomplete="tel" maxlength="30" placeholder="Contoh: 081234567890">
                        @error('phone')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="field">
                        <label for="study_program">Program studi</label>
                        <input id="study_program" name="study_program" value="{{ old('study_program', $user->study_program) }}" maxlength="120" placeholder="Contoh: Teknik Informatika">
                        @error('study_program')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="field full">
                        <label for="bio">Tentang saya</label>
                        <textarea id="bio" name="bio" rows="4" maxlength="500" placeholder="Ceritakan sedikit tentang dirimu">{{ old('bio', $user->bio) }}</textarea>
                        <span class="hint">Maksimal 500 karakter.</span>
                        @error('bio')<span class="error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="actions">
                    <a class="button" href="{{ route('activities.index') }}">Batal</a>
                    <button class="button primary" type="submit">Simpan profil</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
