@extends('mainlayout')

@section('title', 'My Account | Findora')
@section('description', 'Manage your Findora account name, email, and password.')

@section('main_content')

    <section class="account-section">

        <div class="account-card">

            <span class="eyebrow">FINDORA ACCOUNT</span>

            <h1>My <em>Account.</em></h1>

            <p class="account-intro">
                On this page you can view, update, and delete your account details.
            </p>

            @if (session('success'))
                <p class="form-success">{{ session('success') }}</p>
            @endif

            <form method="POST" action="{{ route('account.update') }}">

                @csrf
                @method('PUT')

                <div class="form-field">
                    <label for="name">Name</label>
                    <input id="name" class="form-input" type="text" name="name" value="{{ old('name', $user->name) }}" required>

                    @error('name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="email">Email</label>
                    <input id="email" class="form-input" type="email" name="email" value="{{ old('email', $user->email) }}" required>

                    @error('email')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="password">New password <span>(leave blank to keep it unchanged)</span></label>
                    <input id="password" class="form-input" type="password" name="password" placeholder="••••••••">

                    @error('password')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="password_confirmation">Repeat new password</label>
                    <input id="password_confirmation" class="form-input" type="password" name="password_confirmation" placeholder="••••••••">
                </div>

                <button type="submit" class="form-button">
                    SAVE CHANGES
                </button>

            </form>

            <div class="danger-zone">

                <h2>Delete account</h2>

                <p>Log out of this account, or delete it permanently.</p>

                <div class="account-actions">

                    <form method="POST" action="{{ route('logout') }}">

                        @csrf

                        <button type="submit" class="btn-logout">
                            Logout
                        </button>

                    </form>

                    <form method="POST" action="{{ route('account.destroy') }}" onsubmit="return confirm('Are you sure you want to delete your account?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn-danger">
                            Delete Account
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </section>

@endsection
