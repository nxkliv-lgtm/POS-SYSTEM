<form action="{{ isset($customerRequest) ? route('customer-requests.update', $customerRequest) : route('customer-requests.store') }}" method="POST" class="max-w-3xl space-y-4 rounded-xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
    @csrf
    @if (isset($customerRequest)) @method('PUT') @endif
    <div class="grid gap-4 sm:grid-cols-2">
        <div><label for="customer_id" class="mb-1 block text-sm font-medium">Linked customer (optional)</label><select id="customer_id" name="customer_id" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950"><option value="">No linked customer</option>@foreach ($customers as $customer)<option value="{{ $customer->id }}" @selected((string) old('customer_id', $customerRequest->customer_id ?? '') === (string) $customer->id)>{{ $customer->name }}</option>@endforeach</select>@error('customer_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
        <div><label for="customer_name" class="mb-1 block text-sm font-medium">Customer name</label><input id="customer_name" name="customer_name" value="{{ old('customer_name', $customerRequest->customer_name ?? '') }}" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">@error('customer_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
        <div><label for="phone" class="mb-1 block text-sm font-medium">Phone</label><input id="phone" name="phone" value="{{ old('phone', $customerRequest->phone ?? '') }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">@error('phone')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
        <div><label for="email" class="mb-1 block text-sm font-medium">Email</label><input id="email" type="email" name="email" value="{{ old('email', $customerRequest->email ?? '') }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">@error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
    </div>
    <div><label for="subject" class="mb-1 block text-sm font-medium">Subject</label><input id="subject" name="subject" value="{{ old('subject', $customerRequest->subject ?? '') }}" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">@error('subject')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
    <div><label for="description" class="mb-1 block text-sm font-medium">Request details</label><textarea id="description" name="description" rows="4" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">{{ old('description', $customerRequest->description ?? '') }}</textarea>@error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
    @if (isset($customerRequest))
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label for="status" class="mb-1 block text-sm font-medium">Status</label><select id="status" name="status" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">@foreach (['new' => 'New', 'in_progress' => 'In progress', 'resolved' => 'Resolved', 'closed' => 'Closed'] as $value => $label)<option value="{{ $value }}" @selected(old('status', $customerRequest->status) === $value)>{{ $label }}</option>@endforeach</select>@error('status')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div><label for="response_notes" class="mb-1 block text-sm font-medium">Staff response / notes</label><textarea id="response_notes" name="response_notes" rows="3" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">{{ old('response_notes', $customerRequest->response_notes ?? '') }}</textarea>@error('response_notes')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
        </div>
    @endif
    <div class="flex gap-3"><button class="rounded-lg bg-emerald-500 px-4 py-2 font-semibold text-slate-950">{{ isset($customerRequest) ? 'Save request' : 'Log request' }}</button><a href="{{ route('customer-requests.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 dark:border-slate-700">Cancel</a></div>
</form>
@if (! isset($customerRequest))
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const customerSelect = document.getElementById('customer_id');
                const customerName = document.getElementById('customer_name');
                const phone = document.getElementById('phone');
                const email = document.getElementById('email');
                const customers = {{ Illuminate\Support\Js::from($customers->keyBy('id')->map(fn ($customer) => $customer->only(['name', 'phone', 'email']))) }};

                customerSelect.addEventListener('change', () => {
                    const customer = customers[customerSelect.value];
                    if (customer) {
                        customerName.value = customer.name;
                        phone.value = customer.phone || '';
                        email.value = customer.email || '';
                    }
                });
            });
        </script>
    @endpush
@endif
