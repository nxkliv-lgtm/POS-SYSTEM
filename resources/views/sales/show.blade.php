@extends('layouts.app')

@section('title', 'Sale Receipt')
@section('page-title', 'Sale Receipt')

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3 print:hidden">
            <a href="{{ route('sales.index') }}" class="text-sm font-medium text-emerald-700 hover:underline dark:text-emerald-300">
                ← Sales history
            </a>
            <button type="button" onclick="window.print()" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium hover:bg-slate-100 dark:border-slate-700 dark:hover:bg-slate-800">
                Print receipt
            </button>
        </div>

        <article class="rounded-xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900 sm:p-8">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-200 pb-6 dark:border-slate-800">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wide text-emerald-600 dark:text-emerald-400">{{ $storeSettings?->store_name ?? config('app.name') }}</p>
                    @if ($storeSettings?->store_address)<p class="mt-1 text-xs text-slate-500">{{ $storeSettings->store_address }}</p>@endif
                    @if ($storeSettings?->store_phone)<p class="text-xs text-slate-500">{{ $storeSettings->store_phone }}</p>@endif
                    <h2 class="mt-2 text-2xl font-semibold">Sale receipt</h2>
                </div>
                <div class="text-right text-sm">
                    <p class="font-semibold">{{ $sale->invoice_no }}</p>
                    <p class="mt-1 text-slate-500">{{ $sale->created_at->format('M j, Y · g:i A') }}</p>
                </div>
            </div>
            @if ($sale->customer)
                <div class="mt-5 text-sm">
                    <p class="font-medium">Customer: {{ $sale->customer->name }}</p>
                    @if ($sale->customer->phone)<p class="mt-1 text-slate-500">{{ $sale->customer->phone }}</p>@endif
                </div>
            @endif

            <div class="mt-6 overflow-x-auto">
                <table class="w-full min-w-[500px] text-left text-sm">
                    <thead class="text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th scope="col" class="py-3">Product</th>
                            <th scope="col" class="px-3 py-3 text-right">Price</th>
                            <th scope="col" class="px-3 py-3 text-right">Qty</th>
                            <th scope="col" class="py-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach ($sale->items as $item)
                            <tr>
                                <td class="py-3 font-medium">{{ $item->product->name }}</td>
                                <td class="px-3 py-3 text-right">@price($item->unit_price)</td>
                                <td class="px-3 py-3 text-right">{{ $item->quantity }}</td>
                                <td class="py-3 text-right font-medium">@price($item->line_total)</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="ml-auto mt-6 max-w-xs space-y-2 border-t border-slate-200 pt-4 text-sm dark:border-slate-800">
                <div class="flex justify-between text-slate-500">
                    <span>Subtotal</span>
                    <span>@price($sale->subtotal)</span>
                </div>
                <div class="flex justify-between text-slate-500">
                    <span>Tax</span>
                    <span>@price($sale->tax)</span>
                </div>
                <div class="flex justify-between pt-2 text-lg font-semibold">
                    <span>Total</span>
                    <span>@price($sale->total)</span>
                </div>
                <div class="flex justify-between pt-2 text-slate-500">
                    <span>Payment method</span>
                    <span class="capitalize">{{ str_replace('_', ' ', $sale->payment_method) }}</span>
                </div>
                @if ($storeSettings?->receipt_footer)
                    <p class="pt-4 text-center text-xs text-slate-500">{{ $storeSettings->receipt_footer }}</p>
                @endif
            </div>
        </article>
    </div>
@endsection
