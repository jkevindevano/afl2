<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DataController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->is_admin, 403);

        $users = User::latest()->get();

        return view('data.index', compact('users'));
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->is_admin, 403);

        if ($user->id === $request->user()->id) {
            return back()->withErrors([
                'delete' => 'Kamu tidak bisa menghapus akun sendiri dari halaman Data.',
            ]);
        }

        $user->delete();

        return back()->with('success', 'Akun '.$user->name.' berhasil dihapus.');
    }
}
