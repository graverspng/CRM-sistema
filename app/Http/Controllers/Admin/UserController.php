<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('full_name')->paginate(20);

        return view('admin.users.index', [
            'users' => $users,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => ['required', Rule::in([
                User::ROLE_ADMIN,
                User::ROLE_INSPECTOR,
                User::ROLE_ANALYST,
                User::ROLE_BROKER,
            ])],
            'active' => ['nullable', 'boolean'],
        ]);

        $user->role = $data['role'];
        $user->active = (bool) ($data['active'] ?? false);
        $user->save();

        return back()->with('status', 'Lietotājs atjaunināts.');
    }
}
