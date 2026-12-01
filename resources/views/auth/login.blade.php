@extends('auth.layout')

@section('title', 'Masuk')

@section('content')
    <header class="auth-intro">
        <h2>Selamat datang kembali</h2>
        <p>Masuk untuk melihat jadwal dan aktivitasmu.</p>
    </header>

    @if (session('success'))
        <div class="auth-flash">{{ session('success') }}</div>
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
                <button class="password-toggle" type="button" data-password-toggle="password" aria-controls="password" aria-label="Tampilkan kata sandi" aria-pressed="false">Lihat</button>
            </div>
            @error('password')<div class="error">{{ $message }}</div>@enderror
        </div>

        <label class="auth-remember"><input type="checkbox" name="remember"> Ingat saya</label>
        <button class="primary auth-submit" type="submit">Masuk</button>
    </form>

    <p class="auth-link">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
@endsection

@push('scripts')
    <script src="{{ asset('js/password-toggle.js') }}" defer></script>
@endpush