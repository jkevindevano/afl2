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
                'delete' => 'You cannot delete your own account from the User Data page.',
            ]);
        }

        $user->delete();

        return back()->with('success', 'Account '.$user->name.' was deleted successfully.');
    }
}
