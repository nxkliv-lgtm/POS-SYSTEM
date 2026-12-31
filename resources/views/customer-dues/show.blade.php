@extends('layouts.app')
@section('title', 'Due Payments')
@section('page-title', 'Due Payments')
@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div><a href="{{ route('customer-dues.index') }}" class="text-sm font-medium text-emerald-700 hover:underline dark:text-emerald-300">← All dues</a><h2 class="mt-2 text-2xl font-semibold">{{ $customerDue->customer->name }}</h2><p class="mt-1 text-sm text-slate-500">{{ $customerDue->description }}</p></div>
        <a href="{{ route('customer-dues.edit', $customerDue) }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm dark:border-slate-700">Edit due</a>
    </div>
    <section class="mb-6 grid gap-4 sm:grid-cols-3">
        <article class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900"><p class="text-sm text-slate-500">Original amount</p><p class="mt-2 text-xl font-semibold">@price($customerDue->amount)</p></article>
        <article class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900"><p class="text-sm text-slate-500">Paid</p><p class="mt-2 text-xl font-semibold">@price($customerDue->amount_paid)</p></article>
        <article class="rounded-xl border border-amber-200 bg-amber-50 p-5 dark:border-amber-900/70 dark:bg-amber-950/40"><p class="text-sm text-amber-800 dark:text-amber-200">Remaining</p><p class="mt-2 text-xl font-semibold">@price($customerDue->remaining_balance)</p></article>
    </section>
    @if ($customerDue->remainingBalanceInCents() > 0)
        <form action="{{ route('customer-dues.payments.store', $customerDue) }}" method="POST" class="mb-6 rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
            @csrf
            <h3 class="font-semibold">Record a payment</h3>
            <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div><label for="amount" class="mb-1 block text-sm font-medium">Amount</label><input id="amount" name="amount" type="number" min="0.01" max="{{ $customerDue->remaining_balance }}" step="0.01" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">@error('amount')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                <div><label for="paid_at" class="mb-1 block text-sm font-medium">Paid at</label><input id="paid_at" name="paid_at" type="datetime-local" value="{{ now()->format('Y-m-d\TH:i') }}" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">@error('paid_at')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                <div><label for="payment_method" class="mb-1 block text-sm font-medium">Method</label><select id="payment_method" name="payment_method" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950"><option value="cash">Cash</option><option value="card">Card</option><option value="bank_transfer">Bank transfer</option></select></div>
                <div class="flex items-end"><button class="w-full rounded-lg bg-emerald-500 px-4 py-2 font-semibold text-slate-950">Save payment</button></div>
            </div>
            <div class="mt-4"><label for="paymentNotes" class="mb-1 block text-sm font-medium">Notes (optional)</label><input id="paymentNotes" name="notes" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950"></div>
        </form>
    @endif
    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="border-b border-slate-200 p-5 dark:border-slate-800"><h3 class="font-semibold">Payment history</h3></div>
        <div class="overflow-x-auto"><table class="w-full min-w-[600px] text-left text-sm"><thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500 dark:bg-slate-800/70"><tr><th class="px-5 py-3">Date</th><th class="px-5 py-3">Method</th><th class="px-5 py-3">Notes</th><th class="px-5 py-3 text-right">Amount</th></tr></thead><tbody class="divide-y divide-slate-200 dark:divide-slate-800">
            @forelse ($customerDue->payments as $payment)<tr><td class="px-5 py-4">{{ $payment->paid_at->format('M j, Y · g:i A') }}</td><td class="px-5 py-4 capitalize">{{ str_replace('_', ' ', $payment->payment_method) }}</td><td class="px-5 py-4 text-slate-500">{{ $payment->notes ?: '—' }}</td><td class="px-5 py-4 text-right font-medium">@price($payment->amount)</td></tr>@empty<tr><td colspan="4" class="px-5 py-10 text-center text-slate-500">No payments recorded for this due.</td></tr>@endforelse
        </tbody></table></div>
    </section>
@endsection
