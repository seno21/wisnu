<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::latest()->get();
        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|max:150',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:admin,bendahara,ketua_rt,sekretaris',
            'permissions' => 'nullable|array',
            'permissions.*' => 'string|in:posts,galleries,citizens,teams,categories,finance_view,finance_manage,finance_report,users,logs',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        $validated['permissions'] = $validated['permissions'] ?? [];

        $user = User::create($validated);

        activity_log(
            $request->user(),
            'create',
            'User',
            $user->id,
            "Membuat user {$user->name} ({$user->email}) dengan role {$user->role}",
            null,
            $validated,
            $request
        );

        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|max:150',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
            'role' => 'required|in:admin,bendahara,ketua_rt,sekretaris',
            'permissions' => 'nullable|array',
            'permissions.*' => 'string|in:posts,galleries,citizens,teams,categories,finance_view,finance_manage,finance_report,users,logs',
        ]);

        $oldValues = $user->only(['name', 'email', 'role']);

        if ($validated['password']) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['permissions'] = $validated['permissions'] ?? [];

        $user->update($validated);

        activity_log(
            $request->user(),
            'update',
            'User',
            $user->id,
            "Mengupdate user {$user->name} ({$user->email})",
            $oldValues,
            $user->only(['name', 'email', 'role']),
            $request
        );

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        $oldValues = $user->only(['name', 'email', 'role']);
        $name = $user->name;
        $email = $user->email;

        $user->delete();

        activity_log(
            $request->user(),
            'delete',
            'User',
            $user->id,
            "Menghapus user {$name} ({$email})",
            $oldValues,
            null,
            $request
        );

        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }
}
