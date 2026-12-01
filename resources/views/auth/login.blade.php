@extends('auth.layout')

@section('title', 'Login | Findora')

@section('auth_content')

    <span class="auth-eyebrow">FINDORA ACCOUNT</span>

    <h1 class="auth-title">Welcome <em>back.</em></h1>

    <p class="auth-subtitle">
        Masuk untuk mengelola akun Findora kamu.
    </p>

    <form method="POST" action="{{ route('login.store') }}" class="auth-form">

        @csrf

        <div class="form-field">
            <input class="form-input" type="email" name="email" value="{{ old('email') }}" placeholder="email" required autofocus>

            @error('email')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-field">
            <input class="form-input" type="password" name="password" placeholder="password" required>

            @error('password')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="form-button">
            LOGIN
        </button>

    </form>

    <p class="auth-switch">
        Not registered?
        <a href="{{ route('register') }}">Create an account</a>
    </p>

@endsection
