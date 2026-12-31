@extends('layouts.app')

@section('title', 'Expense Tracker')
@section('page-title', 'Expense Tracker')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-emerald-600 dark:text-emerald-400">OPERATIONS</p>
            <h2 class="mt-1 text-2xl font-semibold">Expense tracker</h2>
            <p class="mt-1 text-sm text-slate-500">Record and review store operating expenses.</p>
        </div>
        <a href="{{ route('expenses.create') }}" class="rounded-lg bg-emerald-500 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-emerald-400">Record expense</a>
    </div>

    <section class="mb-5 grid gap-4 sm:grid-cols-2">
        <article class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500">Expenses this month</p>
            <p class="mt-2 text-2xl font-semibold">@price($monthTotal)</p>
        </article>
        <article class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500">Filtered total</p>
            <p class="mt-2 text-2xl font-semibold">@price($totalAmount)</p>
        </article>
    </section>

    <form method="GET" action="{{ route('expenses.index') }}" class="mb-4 grid gap-3 rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900 md:grid-cols-[minmax(12rem,1fr)_12rem_12rem_auto]">
        <label class="sr-only" for="expenseSearch">Search expenses</label>
        <input id="expenseSearch" type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search title or category" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-950">
        <label class="sr-only" for="startDate">From date</label>
        <input id="startDate" type="date" name="start_date" value="{{ $filters['start_date'] ?? '' }}" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-950">
        <label class="sr-only" for="endDate">To date</label>
        <input id="endDate" type="date" name="end_date" value="{{ $filters['end_date'] ?? '' }}" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-950">
        <div class="flex gap-2">
            <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white dark:bg-emerald-500 dark:text-slate-950">Filter</button>
            <a href="{{ route('expenses.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm dark:border-slate-700">Reset</a>
        </div>
    </form>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[750px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500 dark:bg-slate-800/70">
                    <tr><th class="px-5 py-3">Expense</th><th class="px-5 py-3">Category</th><th class="px-5 py-3">Date</th><th class="px-5 py-3">Payment</th><th class="px-5 py-3 text-right">Amount</th><th class="px-5 py-3">Actions</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse ($expenses as $expense)
                        <tr>
                            <td class="px-5 py-4 font-medium">{{ $expense->title }}</td>
                            <td class="px-5 py-4">{{ $expense->category }}</td>
                            <td class="px-5 py-4 text-slate-500">{{ $expense->expense_date->format('M j, Y') }}</td>
                            <td class="px-5 py-4 capitalize">{{ str_replace('_', ' ', $expense->payment_method) }}</td>
                            <td class="px-5 py-4 text-right font-semibold">@price($expense->amount)</td>
                            <td class="px-5 py-4">
                                <div class="flex gap-3">
                                    <a href="{{ route('expenses.edit', $expense) }}" class="font-medium text-emerald-700 hover:underline dark:text-emerald-300">Edit</a>
                                    <form action="{{ route('expenses.destroy', $expense) }}" method="POST" onsubmit="return confirm('Delete this expense record?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="font-medium text-red-600 hover:underline dark:text-red-400">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-12 text-center text-slate-500">No expenses match these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 px-5 py-3 dark:border-slate-800">{{ $expenses->links() }}</div>
    </div>
@endsection
