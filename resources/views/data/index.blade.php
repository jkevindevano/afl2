@extends('mainlayout')

@section('title', 'User Data | Findora')
@section('description', 'Admin page to view and delete Findora user accounts.')

@section('main_content')

    <section class="data-section">

        <div class="data-heading">

            <span class="eyebrow">ADMIN PANEL</span>

            <h1>User <em>Data.</em></h1>

            <p>All registered Findora accounts.</p>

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
                        <th>No.</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Joined Date</th>
                        <th>Actions</th>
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
                                    <span class="data-muted">Your account</span>
                                @else
                                    <form method="POST" action="{{ route('data.destroy', $user) }}" onsubmit="return confirm('Delete account {{ $user->name }}?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-small-danger">
                                            Delete
                                        </button>

                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="data-empty">No registered users yet.</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    </section>

@endsection
