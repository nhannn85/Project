<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::query()->orderByDesc('id')->get();

        return view('admin.users.index', compact('users'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'role'  => ['required', 'in:admin,editor,customer'],
        ]);

        // Strict: admin users cannot have their role changed
        if ($user->role === 'admin') {
            unset($data['role']);
        }

        $user->fill($data)->save();

        return redirect()->route('admin.users.index')->with('success', 'Cap nhat tai khoan thanh cong!');
    }
}
