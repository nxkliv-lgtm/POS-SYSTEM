@extends('layouts.app')
@section('title', 'Settings')
@section('page-title', 'Settings')
@section('content')
    <div class="mb-6"><p class="text-sm font-medium text-emerald-600 dark:text-emerald-400">CONFIGURATION</p><h2 class="mt-1 text-2xl font-semibold">Store settings</h2><p class="mt-1 text-sm text-slate-500">Update store details, currency, and checkout tax.</p></div>
    <form action="{{ route('settings.update') }}" method="POST" class="max-w-4xl space-y-6 rounded-xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
        @csrf
        @method('PUT')
        <section>
            <h3 class="font-semibold">Store profile</h3>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div><label for="store_name" class="mb-1 block text-sm font-medium">Store name</label><input id="store_name" name="store_name" value="{{ old('store_name', $settings->store_name ?? 'ShopSync Pro') }}" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">@error('store_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                <div><label for="store_email" class="mb-1 block text-sm font-medium">Email</label><input id="store_email" type="email" name="store_email" value="{{ old('store_email', $settings->store_email ?? '') }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">@error('store_email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                <div><label for="store_phone" class="mb-1 block text-sm font-medium">Phone</label><input id="store_phone" name="store_phone" value="{{ old('store_phone', $settings->store_phone ?? '') }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">@error('store_phone')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                <div><label for="store_address" class="mb-1 block text-sm font-medium">Address</label><input id="store_address" name="store_address" value="{{ old('store_address', $settings->store_address ?? '') }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">@error('store_address')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            </div>
        </section>
        <section class="border-t border-slate-200 pt-5 dark:border-slate-800">
            <h3 class="font-semibold">Currency & tax</h3>
            <p class="mt-1 text-sm text-slate-500">Tax is applied to new sales only. Past receipts remain unchanged.</p>
            <div class="mt-4 grid gap-4 sm:grid-cols-3">
                <div><label for="currency_code" class="mb-1 block text-sm font-medium">Currency code</label><input id="currency_code" name="currency_code" value="{{ old('currency_code', $settings->currency_code ?? config('app.currency_code', 'USD')) }}" required maxlength="3" pattern="[A-Z]{3}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 uppercase dark:border-slate-700 dark:bg-slate-950">@error('currency_code')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                <div><label for="currency_symbol" class="mb-1 block text-sm font-medium">Currency symbol</label><input id="currency_symbol" name="currency_symbol" value="{{ old('currency_symbol', $settings->currency_symbol ?? config('app.currency_symbol', '$')) }}" required maxlength="5" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">@error('currency_symbol')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                <div><label for="tax_rate" class="mb-1 block text-sm font-medium">Sales tax rate (%)</label><input id="tax_rate" type="number" name="tax_rate" min="0" max="100" step="0.01" value="{{ old('tax_rate', $settings->tax_rate ?? '0.00') }}" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">@error('tax_rate')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            </div>
        </section>
        <section class="border-t border-slate-200 pt-5 dark:border-slate-800">
            <h3 class="font-semibold">Receipt</h3>
            <div class="mt-4"><label for="receipt_footer" class="mb-1 block text-sm font-medium">Receipt footer (optional)</label><textarea id="receipt_footer" name="receipt_footer" rows="2" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">{{ old('receipt_footer', $settings->receipt_footer ?? '') }}</textarea>@error('receipt_footer')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
        </section>
        <button class="rounded-lg bg-emerald-500 px-4 py-2 font-semibold text-slate-950">Save settings</button>
    </form>
@endsection
