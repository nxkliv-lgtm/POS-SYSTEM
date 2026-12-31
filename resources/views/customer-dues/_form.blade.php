<form action="{{ isset($customerDue) ? route('customer-dues.update', $customerDue) : route('customer-dues.store') }}" method="POST" class="max-w-2xl space-y-4 rounded-xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
    @csrf
    @if (isset($customerDue)) @method('PUT') @endif
    @if (! isset($customerDue))
        <div><label for="customer_id" class="mb-1 block text-sm font-medium">Customer</label><select id="customer_id" name="customer_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950"><option value="">Choose customer</option>@foreach ($customers as $customer)<option value="{{ $customer->id }}" @selected((string) old('customer_id') === (string) $customer->id)>{{ $customer->name }}{{ $customer->phone ? ' · '.$customer->phone : '' }}</option>@endforeach</select>@error('customer_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
    @else
        <p class="text-sm text-slate-500">Customer: <span class="font-medium text-slate-900 dark:text-slate-100">{{ $customerDue->customer->name }}</span></p>
    @endif
    <div><label for="description" class="mb-1 block text-sm font-medium">Description</label><input id="description" name="description" value="{{ old('description', $customerDue->description ?? '') }}" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">@error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
    @if (! isset($customerDue) || $customerDue->sale_id === null)
        <div><label for="amount" class="mb-1 block text-sm font-medium">Amount ({{ config('app.currency_symbol') }})</label><input id="amount" name="amount" type="number" step="0.01" min="0.01" value="{{ old('amount', $customerDue->amount ?? '') }}" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">@error('amount')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
    @else
        <p class="rounded-lg bg-slate-50 p-3 text-sm text-slate-600 dark:bg-slate-800 dark:text-slate-300">This due is linked to sale {{ $customerDue->sale->invoice_no }}. Its amount is fixed to the sale total.</p>
    @endif
    <div><label for="due_date" class="mb-1 block text-sm font-medium">Due date (optional)</label><input id="due_date" name="due_date" type="date" value="{{ old('due_date', isset($customerDue->due_date) ? $customerDue->due_date->toDateString() : '') }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">@error('due_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
    <div class="flex gap-3"><button class="rounded-lg bg-emerald-500 px-4 py-2 font-semibold text-slate-950">{{ isset($customerDue) ? 'Save due' : 'Record due' }}</button><a href="{{ route('customer-dues.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 dark:border-slate-700">Cancel</a></div>
</form>
