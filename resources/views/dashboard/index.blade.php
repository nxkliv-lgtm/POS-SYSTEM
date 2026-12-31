@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-emerald-600 dark:text-emerald-400">STORE OVERVIEW</p>
            <h2 class="mt-1 text-2xl font-semibold">Good day</h2>
            <p class="mt-1 text-sm text-slate-500">{{ now()->format('l, F j, Y') }}</p>
        </div>
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('products.create') }}" class="rounded-lg bg-emerald-500 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-emerald-400">
                Add product
            </a>
        @endif
    </div>

    <section @class(['grid gap-4', 'sm:grid-cols-2 xl:grid-cols-5' => auth()->user()->role === 'admin']) aria-label="Store metrics">
        <article class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500">Today's sales</p>
            <p class="mt-3 text-2xl font-semibold">@price($todaySales)</p>
            <p class="mt-2 text-xs text-slate-500">{{ $todaySaleCount }} transactions today</p>
        </article>
        @if (auth()->user()->role === 'admin')
            <article class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                <p class="text-sm text-slate-500">Active products</p>
                <p class="mt-3 text-2xl font-semibold">{{ number_format($activeProductCount) }}</p>
                <a href="{{ route('products.index') }}" class="mt-2 inline-block text-xs font-medium text-emerald-700 hover:underline dark:text-emerald-300">
                    Open inventory
                </a>
            </article>
            <article class="rounded-xl border border-amber-200 bg-amber-50 p-5 dark:border-amber-900/70 dark:bg-amber-950/40">
                <p class="text-sm text-amber-800 dark:text-amber-200">Low stock alerts</p>
                <p class="mt-3 text-2xl font-semibold text-amber-950 dark:text-amber-100">{{ number_format($lowStockCount) }}</p>
                <a href="{{ route('products.index', ['low_stock' => 1]) }}" class="mt-2 inline-block text-xs font-medium text-amber-800 hover:underline dark:text-amber-200">
                    Review reorder list
                </a>
            </article>
            <article class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                <p class="text-sm text-slate-500">Inventory at cost</p>
                <p class="mt-3 text-2xl font-semibold">@price($inventoryValue)</p>
                <p class="mt-2 text-xs text-slate-500">Based on active stock on hand</p>
            </article>
            <a href="{{ route('expenses.index') }}" class="rounded-xl border border-slate-200 bg-white p-5 hover:border-emerald-300 dark:border-slate-800 dark:bg-slate-900">
                <p class="text-sm text-slate-500">Expenses this month</p>
                <p class="mt-3 text-2xl font-semibold">@price($expensesThisMonth)</p>
                <p class="mt-2 text-xs font-medium text-emerald-700 dark:text-emerald-300">Open expense tracker</p>
            </a>
        @endif
    </section>

    <section @class(['mt-6 grid gap-6', 'xl:grid-cols-[minmax(0,1.7fr)_minmax(18rem,1fr)]' => auth()->user()->role === 'admin'])>
        <article class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 class="font-semibold">Sales trend</h3>
                    <p class="mt-1 text-sm text-slate-500">Daily sales for the last seven days</p>
                </div>
                <span class="rounded-md bg-slate-100 px-2.5 py-1 text-xs text-slate-600 dark:bg-slate-800 dark:text-slate-300">7 days</span>
            </div>
            <div class="mt-6 grid h-48 grid-cols-7 items-end gap-3 border-b border-l border-slate-200 px-2 dark:border-slate-700">
                @foreach ($salesTrend as $day)
                    <div class="flex h-full flex-col items-center justify-end gap-2">
                        <div class="flex h-full w-full items-end justify-center">
                            <div
                                class="w-full max-w-10 rounded-t bg-emerald-500/80"
                                style="height: {{ $day['height'] }}%"
                                title="{{ $day['date'] }}: {{ config('app.currency_symbol') }}{{ number_format($day['amount'], 2) }}"
                            ></div>
                        </div>
                        <span class="pb-2 text-[11px] text-slate-500">{{ $day['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </article>

        @if (auth()->user()->role === 'admin')
            <article class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h3 class="font-semibold">Low stock alerts</h3>
                        <p class="mt-1 text-sm text-slate-500">Items at or below reorder point</p>
                    </div>
                    <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-900 dark:bg-amber-900/50 dark:text-amber-100">
                        {{ $lowStockCount }}
                    </span>
                </div>
                <div class="mt-4 divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse ($lowStockProducts as $product)
                        <div class="flex items-center justify-between gap-3 py-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium">{{ $product->name }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ $product->category->name }}</p>
                            </div>
                            <p class="shrink-0 text-right text-sm font-medium text-amber-700 dark:text-amber-300">
                                {{ $product->stock }} left
                                <span class="block text-xs font-normal text-slate-500">Reorder {{ $product->reorder_level }}</span>
                            </p>
                        </div>
                    @empty
                        <p class="py-8 text-center text-sm text-slate-500">No products are below their reorder point.</p>
                    @endforelse
                </div>
            </article>
        @endif
    </section>

    <section class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="flex items-center justify-between gap-4 p-5">
            <div>
                <h3 class="font-semibold">Recent transactions</h3>
                <p class="mt-1 text-sm text-slate-500">Latest completed sales</p>
            </div>
            <a href="{{ route('sales.index') }}" class="text-sm font-medium text-emerald-700 hover:underline dark:text-emerald-300">
                View all
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[500px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500 dark:bg-slate-800/70">
                    <tr>
                        <th scope="col" class="px-5 py-3">Invoice</th>
                        <th scope="col" class="px-5 py-3">Date</th>
                        <th scope="col" class="px-5 py-3">Payment method</th>
                        <th scope="col" class="px-5 py-3">Customer</th>
                        <th scope="col" class="px-5 py-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse ($recentSales as $sale)
                        <tr>
                            <td class="px-5 py-3 font-medium">{{ $sale->invoice_no }}</td>
                            <td class="px-5 py-3 text-slate-500">{{ $sale->created_at->format('M j, g:i A') }}</td>
                            <td class="px-5 py-3 capitalize">{{ str_replace('_', ' ', $sale->payment_method) }}</td>
                            <td class="px-5 py-3">{{ $sale->customer?->name ?? 'Walk-in' }}</td>
                            <td class="px-5 py-3 text-right font-medium">@price($sale->total)</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                                No sales recorded yet.
                                <a href="{{ route('sales.create') }}" class="font-medium text-emerald-700 hover:underline dark:text-emerald-300">Start a sale</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
