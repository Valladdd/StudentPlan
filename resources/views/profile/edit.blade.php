<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Edit profil · StudentPlan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box}body{margin:0;background:#f5f7f4;color:#202729;font:14px 'DM Sans',sans-serif;min-height:100vh;padding:34px 18px}.wrap{max-width:720px;margin:auto}.top{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px}.brand{font:800 23px Manrope;letter-spacing:-1px}.brand span{color:#497a66}.back{color:#497a66;text-decoration:none;font-weight:700}.card{background:#fff;border:1px solid #e7ebe6;border-radius:18px;padding:26px}.card h1{font:700 24px Manrope;margin:0 0 7px}.intro{color:#84908e;margin:0 0 22px}.grid{display:grid;grid-template-columns:1fr 1fr;gap:15px}.field{display:flex;flex-direction:column;gap:7px}.field.full{grid-column:1/-1}.field label{font-size:12px;font-weight:700;color:#58645e}.field input,.field textarea{width:100%;border:1px solid #e1e7e1;border-radius:10px;padding:11px;font:inherit}.field textarea{resize:vertical}.field input:focus,.field textarea:focus{outline:2px solid #c8ddce;border-color:#497a66}.hint{font-size:11px;color:#84908e}.error{font-size:12px;color:#ae5144}.flash{background:#e8f3ea;color:#427455;border-radius:9px;padding:11px 13px;margin-bottom:18px}.actions{display:flex;justify-content:flex-end;gap:9px;margin-top:20px}.button{display:inline-block;border:1px solid #e1e7e1;border-radius:9px;background:white;color:#58645e;padding:10px 15px;text-decoration:none;font:700 13px 'DM Sans',sans-serif;cursor:pointer}.button.primary{border-color:#497a66;background:#497a66;color:white}@media(max-width:560px){body{padding:22px 14px}.card{padding:20px}.grid{grid-template-columns:1fr}.field.full{grid-column:auto}.top{margin-bottom:18px}}
    </style>
</head>
<body>
<main class="wrap">
    <header class="top"><div class="brand">student<span>plan</span></div><a class="back" href="{{ route('activities.index') }}">← Kembali ke jadwal</a></header>
    <section class="card">
        <h1>Profil akun</h1>
        <p class="intro">Perbarui nama dan informasi yang ingin ditampilkan pada akunmu.</p>
        @if(session('success'))<div class="flash">{{ session('success') }}</div>@endif
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')
            <div class="grid">
                <div class="field"><label for="name">Nama *</label><input id="name" name="name" value="{{ old('name', $user->name) }}" autocomplete="name" maxlength="100" required>@error('name')<span class="error">{{ $message }}</span>@enderror</div>
                <div class="field"><label for="email">Email *</label><input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" autocomplete="email" maxlength="255" required>@error('email')<span class="error">{{ $message }}</span>@enderror</div>
                <div class="field"><label for="phone">Nomor telepon</label><input id="phone" name="phone" type="tel" value="{{ old('phone', $user->phone) }}" autocomplete="tel" maxlength="30" placeholder="Contoh: 081234567890">@error('phone')<span class="error">{{ $message }}</span>@enderror</div>
                <div class="field"><label for="study_program">Program studi</label><input id="study_program" name="study_program" value="{{ old('study_program', $user->study_program) }}" maxlength="120" placeholder="Contoh: Teknik Informatika">@error('study_program')<span class="error">{{ $message }}</span>@enderror</div>
                <div class="field full"><label for="bio">Tentang saya</label><textarea id="bio" name="bio" rows="4" maxlength="500" placeholder="Ceritakan sedikit tentang dirimu">{{ old('bio', $user->bio) }}</textarea><span class="hint">Maksimal 500 karakter.</span>@error('bio')<span class="error">{{ $message }}</span>@enderror</div>
            </div>
            <div class="actions"><a class="button" href="{{ route('activities.index') }}">Batal</a><button class="button primary" type="submit">Simpan profil</button></div>
        </form>
    </section>
</main>
</body>
</html>
