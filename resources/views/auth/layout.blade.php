<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#294c3c">
    <title>@yield('title') · StudentPlan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Lora:wght@500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/studentplan.css') }}?v=20261202-4">
</head>
<body class="auth-page">
    <main class="auth-layout">
        <aside class="auth-story">
            <a class="brand" href="{{ route('login') }}">student<span>plan</span><small>rencana kampus, satu tempat</small></a>
            <div class="story-copy">
                <div class="story-kicker">PENGATUR AKTIVITAS MAHASISWA</div>
                <h1>Biar hal penting<br>tak terlewat.</h1>
                <p>Catat tugas, jadwal, dan janji dalam satu tempat. Buka lagi saat kamu menyusun hari.</p>
            </div>
            <div class="story-note"><span></span>Dibuat untuk ritme kuliah yang padat.</div>
        </aside>
        <section class="auth-panel">
            <div class="auth-card">
                <a class="brand auth-mobile-brand" href="{{ route('login') }}">student<span>plan</span></a>
                @yield('content')
            </div>
        </section>
    </main>
    @stack('scripts')
</body>
</html>
