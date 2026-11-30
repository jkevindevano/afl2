@extends('mainlayout')

@section('title', 'Akun Saya | Findora')
@section('description', 'Kelola nama, email, dan password akun Findora kamu.')

@section('main_content')

    <section class="account-section">

        <div class="account-card">

            <span class="eyebrow">FINDORA ACCOUNT</span>

            <h1>Akun <em>Saya.</em></h1>

            <p class="account-intro">
                Di halaman ini kamu bisa melihat, mengubah, dan menghapus data akun.
            </p>

            @if (session('success'))
                <p class="form-success">{{ session('success') }}</p>
            @endif

            <form method="POST" action="{{ route('account.update') }}">

                @csrf
                @method('PUT')

                <div class="form-field">
                    <label for="name">Nama</label>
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
                    <label for="password">Password baru <span>(kosongkan jika tidak diubah)</span></label>
                    <input id="password" class="form-input" type="password" name="password" placeholder="••••••••">

                    @error('password')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="password_confirmation">Ulangi password baru</label>
                    <input id="password_confirmation" class="form-input" type="password" name="password_confirmation" placeholder="••••••••">
                </div>

                <button type="submit" class="form-button">
                    SIMPAN PERUBAHAN
                </button>

            </form>

            <div class="danger-zone">

                <h2>Hapus akun</h2>

                <p>Logout dari akun ini, atau hapus akun secara permanen.</p>

                <div class="account-actions">

                    <form method="POST" action="{{ route('logout') }}">

                        @csrf

                        <button type="submit" class="btn-logout">
                            Logout
                        </button>

                    </form>

                    <form method="POST" action="{{ route('account.destroy') }}" onsubmit="return confirm('Yakin ingin menghapus akun?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn-danger">
                            Hapus Akun
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </section>

@endsection
