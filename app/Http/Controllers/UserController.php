<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::query()->orderBy('name')->paginate(15);

        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        return view('users.form', ['user' => new User()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:admin,cashier'],
            'is_active' => ['required', 'boolean'],
            'password' => ['required', 'string', 'min:10', 'confirmed'],
        ]);

        User::query()->create($validated);

        return redirect()->route('users.index')->with('success', 'Team member created.');
    }

    public function edit(User $user): View
    {
        return view('users.form', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'role' => ['required', 'in:admin,cashier'],
            'is_active' => ['required', 'boolean'],
            'password' => ['nullable', 'string', 'min:10', 'confirmed'],
        ]);

        if ($request->user()->is($user) && ($validated['role'] !== 'admin' || ! (bool) $validated['is_active'])) {
            return back()->withInput()->with('error', 'You cannot remove your own administrator access or deactivate yourself.');
        }

        if (
            $user->role === 'admin'
            && $user->is_active
            && ($validated['role'] !== 'admin' || ! (bool) $validated['is_active'])
            && $this->isLastActiveAdministrator($user)
        ) {
            return back()->withInput()->with('error', 'The store must have at least one active administrator.');
        }

        if ($validated['password'] === null) {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'Team member updated.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        if ($this->isLastActiveAdministrator($user)) {
            return back()->with('error', 'The store must have at least one active administrator.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Team member deleted.');
    }

    private function isLastActiveAdministrator(User $user): bool
    {
        return $user->role === 'admin'
            && $user->is_active
            && User::query()->where('role', 'admin')->where('is_active', true)->count() === 1;
    }
}
