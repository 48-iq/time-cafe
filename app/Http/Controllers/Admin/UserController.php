<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function block(User $user): RedirectResponse
    {
        $authUser = request()->user();

        if ($user->id === $authUser->id) {
            abort(403);
        }

        if ($user->isAdmin() && ! $authUser->isSuperAdmin()) {
            abort(403);
        }

        if ($user->isSuperAdmin()) {
            abort(403);
        }

        $user->update(['is_blocked' => ! $user->is_blocked]);

        return back();
    }

    public function changeRole(Request $request, User $user): RedirectResponse
    {
        $request->validate(['role' => ['required', 'string', 'in:user,admin,super_admin']]);

        if (! request()->user()->isSuperAdmin()) {
            abort(403);
        }

        if ($user->isSuperAdmin()) {
            abort(403);
        }

        $user->update(['role' => UserRole::from($request->role)]);

        return back();
    }
}
