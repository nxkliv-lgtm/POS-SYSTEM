@extends('layouts.app')

@section('title', 'Team')
@section('page-title', 'Team')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-emerald-600 dark:text-emerald-400">ADMINISTRATION</p>
            <h2 class="mt-1 text-2xl font-semibold">Team members</h2>
            <p class="mt-1 text-sm text-slate-500">Manage administrator and cashier accounts.</p>
        </div>
        <a href="{{ route('users.create') }}" class="rounded-lg bg-emerald-500 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-emerald-400">Add team member</a>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500 dark:bg-slate-800/70">
                    <tr>
                        <th class="px-5 py-3">Name</th>
                        <th class="px-5 py-3">Email</th>
                        <th class="px-5 py-3">Role</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse ($users as $teamMember)
                        <tr>
                            <td class="px-5 py-4 font-medium">
                                {{ $teamMember->name }}
                                @if (auth()->user()->is($teamMember))
                                    <span class="ml-1 text-xs text-slate-500">(you)</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-slate-500">{{ $teamMember->email }}</td>
                            <td class="px-5 py-4 capitalize">{{ $teamMember->role }}</td>
                            <td class="px-5 py-4">
                                <span @class([
                                    'rounded-full px-2.5 py-1 text-xs font-medium',
                                    'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' => $teamMember->is_active,
                                    'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' => ! $teamMember->is_active,
                                ])>
                                    {{ $teamMember->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex gap-3">
                                    <a href="{{ route('users.edit', $teamMember) }}" class="font-medium text-emerald-700 hover:underline dark:text-emerald-300">Edit</a>
                                    @unless (auth()->user()->is($teamMember))
                                        <form action="{{ route('users.destroy', $teamMember) }}" method="POST" onsubmit="return confirm('Delete this team member?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-medium text-red-600 hover:underline dark:text-red-400">Delete</button>
                                        </form>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-12 text-center text-slate-500">No team members found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 px-5 py-3 dark:border-slate-800">{{ $users->links() }}</div>
    </div>
@endsection
