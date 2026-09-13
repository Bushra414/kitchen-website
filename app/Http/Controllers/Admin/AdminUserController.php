<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    protected function ensureSuperAdmin(): void
    {
        if (!auth()->check() || !auth()->user()->hasRole('super_admin')) {
            abort(403, 'Unauthorized. Super Administrator access required.');
        }
    }

    public function index(Request $request)
    {
        $this->ensureSuperAdmin();

        $query = User::role(['admin', 'super_admin'])->latest();

        if ($request->filled('q')) {
            $q = $request->get('q');
            $query->where(function ($sq) use ($q) {
                $sq->where('name', 'LIKE', "%{$q}%")
                   ->orWhere('username', 'LIKE', "%{$q}%")
                   ->orWhere('email', 'LIKE', "%{$q}%")
                   ->orWhere('phone', 'LIKE', "%{$q}%");
            });
        }

        if ($request->filled('role')) {
            $query->role($request->get('role'));
        }

        $users = $query->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $this->ensureSuperAdmin();
        $roles = ['admin' => 'Admin (Regular)', 'super_admin' => 'Super Administrator'];
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $this->ensureSuperAdmin();
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|min:3|max:50|alpha_dash|unique:users,username',
            'email'    => 'required|email|max:255|unique:users,email',
            'phone'    => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'role'     => 'required|in:admin,super_admin',
        ]);

        $user = User::create([
            'name'              => $validated['name'],
            'username'          => strtolower($validated['username']),
            'email'             => strtolower($validated['email']),
            'phone'             => $validated['phone'] ?? null,
            'password'          => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        $user->syncRoles([$validated['role']]);

        return redirect()->route('admin.users.index')
            ->with('success', "Administrator account for '{$user->name}' created successfully.");
    }

    public function edit(int $id)
    {
        $this->ensureSuperAdmin();
        $user = User::findOrFail($id);
        $roles = ['admin' => 'Admin (Regular)', 'super_admin' => 'Super Administrator'];
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, int $id)
    {
        $this->ensureSuperAdmin();
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|min:3|max:50|alpha_dash|unique:users,username,' . $user->id,
            'email'    => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone'    => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
            'role'     => 'required|in:admin,super_admin',
        ]);

        $userData = [
            'name'     => $validated['name'],
            'username' => strtolower($validated['username']),
            'email'    => strtolower($validated['email']),
            'phone'    => $validated['phone'] ?? null,
        ];

        if (!empty($validated['password'])) {
            $userData['password'] = Hash::make($validated['password']);
        }

        $user->update($userData);
        $user->syncRoles([$validated['role']]);

        return redirect()->route('admin.users.index')
            ->with('success', "Administrator account for '{$user->name}' updated successfully.");
    }

    public function destroy(int $id)
    {
        $this->ensureSuperAdmin();
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'You cannot delete your own Super Administrator account.');
        }

        $userName = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "Administrator account '{$userName}' has been deleted.");
    }
}
