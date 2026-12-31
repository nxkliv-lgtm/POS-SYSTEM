@extends('layouts.app')

@section('title', 'Sales History')
@section('page-title', 'Sales History')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-emerald-600 dark:text-emerald-400">TRANSACTIONS</p>
            <h2 class="mt-1 text-2xl font-semibold">Sales history</h2>
            <p class="mt-1 text-sm text-slate-500">Review completed transactions and receipts.</p>
        </div>
        <a href="{{ route('sales.create') }}" class="rounded-lg bg-emerald-500 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-emerald-400">
            Start a sale
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500 dark:bg-slate-800/70">
                    <tr>
                        <th scope="col" class="px-5 py-3">Invoice</th>
                        <th scope="col" class="px-5 py-3">Date</th>
                        <th scope="col" class="px-5 py-3">Items</th>
                        <th scope="col" class="px-5 py-3">Payment method</th>
                        <th scope="col" class="px-5 py-3">Customer</th>
                        <th scope="col" class="px-5 py-3 text-right">Total</th>
                        <th scope="col" class="px-5 py-3"><span class="sr-only">Receipt</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse ($sales as $sale)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50">
                            <td class="px-5 py-4 font-medium">{{ $sale->invoice_no }}</td>
                            <td class="px-5 py-4 text-slate-500">{{ $sale->created_at->format('M j, Y · g:i A') }}</td>
                            <td class="px-5 py-4">{{ $sale->items_count }}</td>
                            <td class="px-5 py-4 capitalize">{{ str_replace('_', ' ', $sale->payment_method) }}</td>
                            <td class="px-5 py-4">{{ $sale->customer?->name ?? 'Walk-in' }}</td>
                            <td class="px-5 py-4 text-right font-semibold">@price($sale->total)</td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('sales.show', $sale) }}" class="font-medium text-emerald-700 hover:underline dark:text-emerald-300">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <p class="font-medium">No sales recorded yet.</p>
                                <p class="mt-1 text-sm text-slate-500">Completed sales will appear here.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 px-5 py-3 dark:border-slate-800">
            {{ $sales->links() }}
        </div>
    </div>
@endsection
