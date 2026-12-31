@extends('layouts.app')
@section('title', 'Customers & Dues')
@section('page-title', 'Customers & Dues')
@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div><p class="text-sm font-medium text-emerald-600 dark:text-emerald-400">RELATIONSHIPS</p><h2 class="mt-1 text-2xl font-semibold">Customers & Dues</h2><p class="mt-1 text-sm text-slate-500">Manage customer accounts and outstanding balances.</p></div>
        <div class="flex gap-2">
            <a href="{{ route('customer-dues.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium dark:border-slate-700">View dues</a>
            <a href="{{ route('customers.create') }}" class="rounded-lg bg-emerald-500 px-4 py-2 text-sm font-semibold text-slate-950">Add customer</a>
        </div>
    </div>
    <section class="mb-5 grid gap-4 sm:grid-cols-2">
        <article class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900"><p class="text-sm text-slate-500">Customers</p><p class="mt-2 text-2xl font-semibold">{{ number_format($customerCount) }}</p></article>
        <a href="{{ route('customer-dues.index', ['status' => 'open']) }}" class="rounded-xl border border-amber-200 bg-amber-50 p-5 dark:border-amber-900/70 dark:bg-amber-950/40"><p class="text-sm text-amber-800 dark:text-amber-200">Customers with outstanding dues</p><p class="mt-2 text-2xl font-semibold">{{ number_format($openDueCount) }}</p></a>
    </section>
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <nav class="flex gap-2" aria-label="Customer sections">
            <a href="{{ route('customers.index') }}" class="rounded-lg bg-emerald-500/10 px-3 py-2 text-sm font-medium text-emerald-700 dark:text-emerald-300">Customers</a>
            <a href="{{ route('customer-dues.index') }}" class="rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">Dues</a>
        </nav>
        <form method="GET" action="{{ route('customers.index') }}" class="flex gap-2">
            <label class="sr-only" for="customerSearch">Search customers</label>
            <input id="customerSearch" type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Name, phone, or email" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-950">
            <button class="rounded-lg border border-slate-300 px-4 py-2 text-sm dark:border-slate-700">Search</button>
        </form>
    </div>
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="overflow-x-auto"><table class="w-full min-w-[750px] text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500 dark:bg-slate-800/70"><tr><th class="px-5 py-3">Customer</th><th class="px-5 py-3">Phone / Email</th><th class="px-5 py-3 text-right">Sales</th><th class="px-5 py-3 text-right">Due records</th><th class="px-5 py-3">Actions</th></tr></thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                @forelse ($customers as $customer)
                    <tr>
                        <td class="px-5 py-4 font-medium">{{ $customer->name }}</td>
                        <td class="px-5 py-4 text-slate-500">{{ $customer->phone ?: '—' }}<span class="block text-xs">{{ $customer->email ?: '' }}</span></td>
                        <td class="px-5 py-4 text-right">{{ $customer->sales_count }}</td>
                        <td class="px-5 py-4 text-right">{{ $customer->dues_count }}</td>
                        <td class="px-5 py-4"><div class="flex gap-3">
                            <a href="{{ route('customers.edit', $customer) }}" class="font-medium text-emerald-700 hover:underline dark:text-emerald-300">Edit</a>
                            <form action="{{ route('customers.destroy', $customer) }}" method="POST" onsubmit="return confirm('Delete this customer?')">@csrf @method('DELETE')<button class="font-medium text-red-600 hover:underline dark:text-red-400">Delete</button></form>
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-12 text-center text-slate-500">No customers found. Add one to record customer credit sales or dues.</td></tr>
                @endforelse
            </tbody>
        </table></div>
        <div class="border-t border-slate-200 px-5 py-3 dark:border-slate-800">{{ $customers->links() }}</div>
    </div>
@endsection
