@extends('auth.layout')

@section('title', 'Buat akun')

@section('content')
    <header class="auth-intro">
        <h2>Buat akun StudentPlan</h2>
        <p>Mulai catat kegiatan kampusmu dalam satu daftar.</p>
    </header>

    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <div class="field">
            <label for="name">Nama</label>
            <input id="name" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="100" required autofocus>
            @error('name')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
            @error('email')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="field">
            <label for="password">Kata sandi <span style="font-weight:400">(minimal 8 karakter)</span></label>
            <div class="password-control">
                <input id="password" name="password" type="password" autocomplete="new-password" required>
                <button class="password-toggle" type="button" data-password-toggle="password" aria-controls="password" aria-label="Tampilkan kata sandi" aria-pressed="false">Lihat</button>
            </div>
            @error('password')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="field">
            <label for="password_confirmation">Ulangi kata sandi</label>
            <div class="password-control">
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                <button class="password-toggle" type="button" data-password-toggle="password_confirmation" aria-controls="password_confirmation" aria-label="Tampilkan kata sandi" aria-pressed="false">Lihat</button>
            </div>
        </div>

        <button class="primary auth-submit" type="submit">Buat akun</button>
    </form>

    <p class="auth-link">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection

@push('scripts')
    <script src="{{ asset('js/password-toggle.js') }}" defer></script>
@endpush