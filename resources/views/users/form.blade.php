@extends('layouts.app')

@section('title', isset($user->id) ? 'Edit Team Member' : 'Add Team Member')
@section('page-title', isset($user->id) ? 'Edit Team Member' : 'Add Team Member')

@section('content')
    <div class="mb-6">
        <a href="{{ route('users.index') }}" class="text-sm font-medium text-emerald-700 hover:underline dark:text-emerald-300">← Back to team</a>
        <h2 class="mt-3 text-2xl font-semibold">{{ isset($user->id) ? 'Edit team member' : 'Create team member' }}</h2>
        <p class="mt-1 text-sm text-slate-500">Passwords must be at least 10 characters.</p>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800 dark:border-red-900 dark:bg-red-950 dark:text-red-200" role="alert">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ isset($user->id) ? route('users.update', $user) : route('users.store') }}" method="POST" class="max-w-2xl space-y-5 rounded-xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
        @csrf
        @if (isset($user->id))
            @method('PUT')
        @endif

        <div>
            <label for="name" class="mb-1 block text-sm font-medium">Full name</label>
            <input id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="255"
                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">
        </div>
        <div>
            <label for="email" class="mb-1 block text-sm font-medium">Email address</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="role" class="mb-1 block text-sm font-medium">Role</label>
                <select id="role" name="role" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">
                    <option value="cashier" @selected(old('role', $user->role ?? 'cashier') === 'cashier')>Cashier</option>
                    <option value="admin" @selected(old('role', $user->role ?? 'cashier') === 'admin')>Administrator</option>
                </select>
            </div>
            <div>
                <label for="is_active" class="mb-1 block text-sm font-medium">Account status</label>
                <select id="is_active" name="is_active" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">
                    <option value="1" @selected((string) old('is_active', $user->is_active ?? true) === '1')>Active</option>
                    <option value="0" @selected((string) old('is_active', $user->is_active ?? true) === '0')>Inactive</option>
                </select>
            </div>
        </div>
        <div>
            <label for="password" class="mb-1 block text-sm font-medium">{{ isset($user->id) ? 'New password (leave blank to keep current)' : 'Password' }}</label>
            <input id="password" name="password" type="password" @required(! isset($user->id)) autocomplete="new-password"
                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">
        </div>
        <div>
            <label for="password_confirmation" class="mb-1 block text-sm font-medium">Confirm password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" @required(! isset($user->id)) autocomplete="new-password"
                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">
        </div>
        <div class="flex gap-3">
            <button type="submit" class="rounded-lg bg-emerald-500 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-emerald-400">{{ isset($user->id) ? 'Save changes' : 'Create account' }}</button>
            <a href="{{ route('users.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm dark:border-slate-700">Cancel</a>
        </div>
    </form>
@endsection
