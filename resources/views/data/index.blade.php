@extends('mainlayout')

@section('title', 'Data User | Findora')
@section('description', 'Halaman admin untuk melihat dan menghapus akun user Findora.')

@section('main_content')

    <section class="data-section">

        <div class="data-heading">

            <span class="eyebrow">ADMIN PANEL</span>

            <h1>Data <em>User.</em></h1>

            <p>Semua akun yang sudah terdaftar di Findora.</p>

        </div>

        @if (session('success'))
            <p class="form-success">{{ session('success') }}</p>
        @endif

        @error('delete')
            <p class="form-error">{{ $message }}</p>
        @enderror

        <div class="data-table-wrap">

            <table class="data-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Tanggal Daftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span @class(['data-badge', 'is-admin' => $user->is_admin])>
                                    {{ $user->is_admin ? 'Admin' : 'User' }}
                                </span>
                            </td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                            <td>
                                @if ($user->id === auth()->id())
                                    <span class="data-muted">Akun kamu</span>
                                @else
                                    <form method="POST" action="{{ route('data.destroy', $user) }}" onsubmit="return confirm('Hapus akun {{ $user->name }}?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-small-danger">
                                            Hapus
                                        </button>

                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="data-empty">Belum ada user yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    </section>

@endsection
