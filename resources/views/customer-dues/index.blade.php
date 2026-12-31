@extends('layouts.app')
@section('title', 'Customer Dues')
@section('page-title', 'Customer Dues')
@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div><p class="text-sm font-medium text-emerald-600 dark:text-emerald-400">ACCOUNTS RECEIVABLE</p><h2 class="mt-1 text-2xl font-semibold">Customer dues</h2><p class="mt-1 text-sm text-slate-500">Track balances and record partial or full payments.</p></div>
        <a href="{{ route('customer-dues.create') }}" class="rounded-lg bg-emerald-500 px-4 py-2 text-sm font-semibold text-slate-950">Record a due</a>
    </div>
    <section class="mb-5 grid gap-4 sm:grid-cols-2">
        <article class="rounded-xl border border-amber-200 bg-amber-50 p-5 dark:border-amber-900/70 dark:bg-amber-950/40"><p class="text-sm text-amber-800 dark:text-amber-200">Outstanding balance</p><p class="mt-2 text-2xl font-semibold">@price($outstandingAmount)</p></article>
        <article class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900"><p class="text-sm text-slate-500">Unpaid due records</p><p class="mt-2 text-2xl font-semibold">{{ number_format($openDueCount) }}</p></article>
    </section>
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <nav class="flex gap-2" aria-label="Customer sections"><a href="{{ route('customers.index') }}" class="rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">Customers</a><a href="{{ route('customer-dues.index') }}" class="rounded-lg bg-emerald-500/10 px-3 py-2 text-sm font-medium text-emerald-700 dark:text-emerald-300">Dues</a></nav>
        <form method="GET" action="{{ route('customer-dues.index') }}" class="flex flex-wrap gap-2">
            <label class="sr-only" for="dueSearch">Search customer</label><input id="dueSearch" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search customer" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-950">
            <label class="sr-only" for="dueStatus">Filter by due status</label><select id="dueStatus" name="status" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-950"><option value="">All statuses</option>@foreach (['open' => 'Open', 'partial' => 'Partial', 'paid' => 'Paid'] as $value => $label)<option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>@endforeach</select>
            <button class="rounded-lg border border-slate-300 px-4 py-2 text-sm dark:border-slate-700">Filter</button>
        </form>
    </div>
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="overflow-x-auto"><table class="w-full min-w-[850px] text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500 dark:bg-slate-800/70"><tr><th class="px-5 py-3">Customer / Due</th><th class="px-5 py-3">Due date</th><th class="px-5 py-3 text-right">Amount</th><th class="px-5 py-3 text-right">Remaining</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Actions</th></tr></thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                @forelse ($dues as $due)
                    <tr>
                        <td class="px-5 py-4"><span class="block font-medium">{{ $due->customer->name }}</span><span class="block text-xs text-slate-500">{{ $due->description }}</span></td>
                        <td class="px-5 py-4 text-slate-500">{{ $due->due_date?->format('M j, Y') ?? 'Not set' }}</td>
                        <td class="px-5 py-4 text-right">@price($due->amount)</td>
                        <td class="px-5 py-4 text-right font-semibold">@price($due->remaining_balance)</td>
                        <td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-medium @class(['bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200' => $due->status === 'paid', 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-200' => $due->status !== 'paid'])">{{ ucfirst($due->status) }}</span></td>
                        <td class="px-5 py-4"><div class="flex gap-3"><a href="{{ route('customer-dues.show', $due) }}" class="font-medium text-emerald-700 hover:underline dark:text-emerald-300">Payments</a><a href="{{ route('customer-dues.edit', $due) }}" class="font-medium text-slate-600 hover:underline dark:text-slate-300">Edit</a></div></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-12 text-center text-slate-500">No customer dues found.</td></tr>
                @endforelse
            </tbody>
        </table></div>
        <div class="border-t border-slate-200 px-5 py-3 dark:border-slate-800">{{ $dues->links() }}</div>
    </div>
@endsection
