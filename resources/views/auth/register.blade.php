@extends('auth.layout')

@section('title', 'Register | Findora')

@section('auth_content')

    <span class="auth-eyebrow">JOIN FINDORA</span>

    <h1 class="auth-title">Create <em>account.</em></h1>

    <p class="auth-subtitle">
        Create an account to save your profile and account details.
    </p>

    <form method="POST" action="{{ route('register.store') }}" class="auth-form">

        @csrf

        <div class="form-field">
            <input class="form-input" type="text" name="name" value="{{ old('name') }}" placeholder="name" required autofocus>

            @error('name')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-field">
            <input class="form-input" type="email" name="email" value="{{ old('email') }}" placeholder="email" required>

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

        <div class="form-field">
            <input class="form-input" type="password" name="password_confirmation" placeholder="confirm password" required>
        </div>

        <button type="submit" class="form-button">
            REGISTER
        </button>

    </form>

    <p class="auth-switch">
        Already have an account?
        <a href="{{ route('login') }}">Login</a>
    </p>

@endsection
