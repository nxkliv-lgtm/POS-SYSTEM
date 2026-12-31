@extends('layouts.app')
@section('title', 'Customer Requests')
@section('page-title', 'Customer Requests')
@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div><p class="text-sm font-medium text-emerald-600 dark:text-emerald-400">CUSTOMER CARE</p><h2 class="mt-1 text-2xl font-semibold">Customer requests</h2><p class="mt-1 text-sm text-slate-500">Track requests, questions, and follow-up status.</p></div>
        <a href="{{ route('customer-requests.create') }}" class="rounded-lg bg-emerald-500 px-4 py-2 text-sm font-semibold text-slate-950">Log request</a>
    </div>
    <section class="mb-5 grid gap-4 sm:grid-cols-2">
        <article class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900"><p class="text-sm text-slate-500">New requests</p><p class="mt-2 text-2xl font-semibold">{{ number_format($newCount) }}</p></article>
        <article class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900"><p class="text-sm text-slate-500">In progress</p><p class="mt-2 text-2xl font-semibold">{{ number_format($inProgressCount) }}</p></article>
    </section>
    <form method="GET" action="{{ route('customer-requests.index') }}" class="mb-4 flex flex-wrap gap-2">
        <label class="sr-only" for="requestSearch">Search requests</label><input id="requestSearch" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Customer, subject, or phone" class="min-w-56 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-950">
        <label class="sr-only" for="requestStatus">Filter by status</label><select id="requestStatus" name="status" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-950"><option value="">All statuses</option>@foreach (['new' => 'New', 'in_progress' => 'In progress', 'resolved' => 'Resolved', 'closed' => 'Closed'] as $value => $label)<option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>@endforeach</select>
        <button class="rounded-lg border border-slate-300 px-4 py-2 text-sm dark:border-slate-700">Filter</button>
    </form>
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="overflow-x-auto"><table class="w-full min-w-[850px] text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500 dark:bg-slate-800/70"><tr><th class="px-5 py-3">Request</th><th class="px-5 py-3">Customer</th><th class="px-5 py-3">Submitted</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Actions</th></tr></thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                @forelse ($requests as $customerRequest)
                    <tr>
                        <td class="px-5 py-4"><span class="block font-medium">{{ $customerRequest->subject }}</span><span class="block max-w-sm truncate text-xs text-slate-500">{{ $customerRequest->description }}</span></td>
                        <td class="px-5 py-4">{{ $customerRequest->customer_name }}<span class="block text-xs text-slate-500">{{ $customerRequest->phone ?: '—' }}</span></td>
                        <td class="px-5 py-4 text-slate-500">{{ $customerRequest->created_at->format('M j, Y') }}</td>
                        <td class="px-5 py-4"><span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium dark:bg-slate-800">{{ str_replace('_', ' ', ucfirst($customerRequest->status)) }}</span></td>
                        <td class="px-5 py-4"><div class="flex gap-3"><a href="{{ route('customer-requests.edit', $customerRequest) }}" class="font-medium text-emerald-700 hover:underline dark:text-emerald-300">Review</a><form action="{{ route('customer-requests.destroy', $customerRequest) }}" method="POST" onsubmit="return confirm('Delete this request?')">@csrf @method('DELETE')<button class="font-medium text-red-600 hover:underline dark:text-red-400">Delete</button></form></div></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-12 text-center text-slate-500">No customer requests found.</td></tr>
                @endforelse
            </tbody>
        </table></div>
        <div class="border-t border-slate-200 px-5 py-3 dark:border-slate-800">{{ $requests->links() }}</div>
    </div>
@endsection
