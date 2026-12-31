<form action="{{ isset($expense) ? route('expenses.update', $expense) : route('expenses.store') }}" method="POST" class="max-w-2xl space-y-4 rounded-xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
    @csrf
    @if (isset($expense))
        @method('PUT')
    @endif
    <div>
        <label for="title" class="mb-1 block text-sm font-medium">Expense title</label>
        <input id="title" name="title" value="{{ old('title', $expense->title ?? '') }}" required maxlength="255" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">
        @error('title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="category" class="mb-1 block text-sm font-medium">Category</label>
            <input id="category" name="category" value="{{ old('category', $expense->category ?? '') }}" list="expenseCategories" required maxlength="100" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">
            <datalist id="expenseCategories"><option>Inventory</option><option>Utilities</option><option>Rent</option><option>Payroll</option><option>Transport</option><option>Maintenance</option><option>Other</option></datalist>
            @error('category')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="amount" class="mb-1 block text-sm font-medium">Amount ({{ config('app.currency_symbol') }})</label>
            <input id="amount" name="amount" type="number" step="0.01" min="0.01" value="{{ old('amount', $expense->amount ?? '') }}" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">
            @error('amount')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="expense_date" class="mb-1 block text-sm font-medium">Expense date</label>
            <input id="expense_date" name="expense_date" type="date" value="{{ old('expense_date', isset($expense) ? $expense->expense_date->toDateString() : now()->toDateString()) }}" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">
            @error('expense_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="payment_method" class="mb-1 block text-sm font-medium">Payment method</label>
            <select id="payment_method" name="payment_method" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">
                @foreach (['cash' => 'Cash', 'card' => 'Card', 'bank_transfer' => 'Bank transfer'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('payment_method', $expense->payment_method ?? 'cash') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('payment_method')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>
    <div>
        <label for="notes" class="mb-1 block text-sm font-medium">Notes</label>
        <textarea id="notes" name="notes" rows="3" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">{{ old('notes', $expense->notes ?? '') }}</textarea>
        @error('notes')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div class="flex gap-3">
        <button class="rounded-lg bg-emerald-500 px-4 py-2 font-semibold text-slate-950">{{ isset($expense) ? 'Save changes' : 'Save expense' }}</button>
        <a href="{{ route('expenses.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 dark:border-slate-700">Cancel</a>
    </div>
</form>
