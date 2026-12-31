@extends('layouts.app')

@section('title', 'POS Terminal')
@section('page-title', 'POS Terminal')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-emerald-600 dark:text-emerald-400">CHECKOUT</p>
            <h2 class="mt-1 text-2xl font-semibold">New sale</h2>
            <p class="mt-1 text-sm text-slate-500">Choose products and confirm payment to complete the sale.</p>
        </div>
        <a href="{{ route('sales.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium hover:bg-slate-100 dark:border-slate-700 dark:hover:bg-slate-800">
            Sales history
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800 dark:border-red-900 dark:bg-red-950 dark:text-red-200" role="alert">
            <p class="font-semibold">Sale could not be completed:</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_22rem]">
        <section>
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <h3 class="font-semibold">Available products</h3>
                <label class="sr-only" for="productSearch">Search available products</label>
                <input
                    id="productSearch"
                    type="search"
                    placeholder="Search products..."
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm sm:w-64 dark:border-slate-700 dark:bg-slate-900"
                >
            </div>
            <div id="productGrid" class="grid gap-3 sm:grid-cols-2 2xl:grid-cols-3">
                @forelse ($products as $product)
                    <button
                        type="button"
                        data-add-product
                        data-product-id="{{ $product->id }}"
                        data-product-name="{{ $product->name }}"
                        data-product-price="{{ $product->price }}"
                        data-product-stock="{{ $product->stock }}"
                        class="rounded-xl border border-slate-200 bg-white p-4 text-left transition hover:border-emerald-400 hover:shadow-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:border-slate-800 dark:bg-slate-900"
                    >
                        <span class="flex items-start justify-between gap-3">
                            <span class="min-w-0">
                                <span class="block truncate font-medium">{{ $product->name }}</span>
                                <span class="mt-1 block truncate text-xs text-slate-500">{{ $product->category->name }} · {{ $product->sku ?: 'No SKU' }}</span>
                            </span>
                            <span class="shrink-0 rounded-lg bg-emerald-50 px-2 py-1 text-sm font-semibold text-emerald-800 dark:bg-emerald-950 dark:text-emerald-200">
                                @price($product->price)
                            </span>
                        </span>
                        <span class="mt-4 flex items-center justify-between text-xs text-slate-500">
                            <span>{{ $product->stock }} in stock</span>
                            <span class="font-medium text-emerald-700 dark:text-emerald-300">Add to cart +</span>
                        </span>
                    </button>
                @empty
                    <div class="col-span-full rounded-xl border border-dashed border-slate-300 p-10 text-center dark:border-slate-700">
                        <p class="font-medium">No products available for sale.</p>
                        <p class="mt-1 text-sm text-slate-500">Active products with stock will appear here.</p>
                        <a href="{{ route('products.create') }}" class="mt-4 inline-block text-sm font-semibold text-emerald-700 hover:underline dark:text-emerald-300">
                            Add a product
                        </a>
                    </div>
                @endforelse
            </div>
            <p id="noProductsMatch" class="mt-5 hidden rounded-lg border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500 dark:border-slate-700">
                No products match your search.
            </p>
        </section>

        <aside class="xl:sticky xl:top-24">
            <form
                id="checkoutForm"
                action="{{ route('sales.store') }}"
                method="POST"
                data-currency-symbol="{{ config('app.currency_symbol') }}"
                data-tax-rate="{{ $taxRate }}"
                class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900"
            >
                @csrf
                <div class="flex items-center justify-between gap-3">
                    <h3 class="font-semibold">Current sale</h3>
                    <span id="cartCount" class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600 dark:bg-slate-800 dark:text-slate-300" aria-live="polite">0 items</span>
                </div>

                <div id="cartItems" class="mt-4 max-h-80 space-y-3 overflow-y-auto">
                    <p id="emptyCart" class="py-8 text-center text-sm text-slate-500">Your cart is empty.</p>
                </div>
                <div id="cartInputs"></div>

                <div class="mt-5 border-t border-slate-200 pt-4 dark:border-slate-800">
                    <div class="flex items-center justify-between text-sm text-slate-500">
                        <span>Subtotal</span>
                        <span id="cartSubtotal">{{ config('app.currency_symbol') }}0.00</span>
                    </div>
                    <div class="mt-2 flex items-center justify-between text-sm text-slate-500">
                        <span>Tax ({{ number_format($taxRate, 2) }}%)</span>
                        <span id="cartTax">{{ config('app.currency_symbol') }}0.00</span>
                    </div>
                    <div class="mt-4 flex items-center justify-between text-lg font-semibold">
                        <span>Total</span>
                        <span id="cartTotal">{{ config('app.currency_symbol') }}0.00</span>
                    </div>
                </div>

                <label for="payment_method" class="mb-1 mt-5 block text-sm font-medium">Payment method</label>
                <select
                    id="payment_method"
                    name="payment_method"
                    required
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-950"
                >
                    <option value="cash" @selected(old('payment_method', 'cash') === 'cash')>Cash</option>
                    <option value="card" @selected(old('payment_method') === 'card')>Card</option>
                    <option value="bank_transfer" @selected(old('payment_method') === 'bank_transfer')>Bank transfer</option>
                    <option value="credit" @selected(old('payment_method') === 'credit')>Customer credit</option>
                </select>

                <div id="customerField" class="mt-4 hidden">
                    <label for="customer_id" class="mb-1 block text-sm font-medium">Customer</label>
                    <select id="customer_id" name="customer_id" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-950">
                        <option value="">Choose customer</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" @selected((string) old('customer_id') === (string) $customer->id)>{{ $customer->name }}{{ $customer->phone ? ' · '.$customer->phone : '' }}</option>
                        @endforeach
                    </select>
                    @error('customer_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    @if ($customers->isEmpty())
                        <a href="{{ route('customers.create') }}" class="mt-2 inline-block text-xs font-medium text-emerald-700 hover:underline dark:text-emerald-300">Add a customer first</a>
                    @endif
                </div>
                <div id="dueDateField" class="mt-4 hidden">
                    <label for="due_date" class="mb-1 block text-sm font-medium">Due date (optional)</label>
                    <input id="due_date" name="due_date" type="date" value="{{ old('due_date') }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-950">
                </div>

                <button
                    id="completeSale"
                    type="submit"
                    disabled
                    class="mt-5 w-full rounded-lg bg-emerald-500 px-4 py-3 text-sm font-semibold text-slate-950 hover:bg-emerald-400 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    Complete sale
                </button>
            </form>
        </aside>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const productGrid = document.getElementById('productGrid');
            const cartItems = document.getElementById('cartItems');
            const cartInputs = document.getElementById('cartInputs');
            const checkoutForm = document.getElementById('checkoutForm');

            if (!productGrid || !cartItems || !cartInputs || !checkoutForm) {
                return;
            }

            const cart = new Map();
            const currencySymbol = checkoutForm.dataset.currencySymbol;
            const taxRate = Number(checkoutForm.dataset.taxRate);
            const emptyCart = document.getElementById('emptyCart');
            const completeSale = document.getElementById('completeSale');
            const productSearch = document.getElementById('productSearch');
            const noProductsMatch = document.getElementById('noProductsMatch');
            const paymentMethod = document.getElementById('payment_method');
            const customerField = document.getElementById('customerField');
            const dueDateField = document.getElementById('dueDateField');
            const customerSelect = document.getElementById('customer_id');
            const previousItems = {{ Illuminate\Support\Js::from(is_array(old('items')) ? old('items') : []) }};

            const formatPrice = (amount) => `${currencySymbol}${amount.toFixed(2)}`;

            Object.entries(previousItems).forEach(([productId, quantity]) => {
                const button = Array.from(productGrid.querySelectorAll('[data-add-product]'))
                    .find((productButton) => productButton.dataset.productId === productId);
                const parsedQuantity = Number(quantity);

                if (!button || !Number.isInteger(parsedQuantity) || parsedQuantity < 1) {
                    return;
                }

                cart.set(productId, {
                    name: button.dataset.productName,
                    price: Number(button.dataset.productPrice),
                    quantity: parsedQuantity,
                    stock: Number(button.dataset.productStock),
                });
            });

            const renderCart = () => {
                cartItems.querySelectorAll('[data-cart-row]').forEach((row) => row.remove());
                cartInputs.replaceChildren();

                let itemCount = 0;
                let subtotal = 0;

                cart.forEach((item, productId) => {
                    itemCount += item.quantity;
                    subtotal += item.price * item.quantity;

                    const row = document.createElement('div');
                    row.dataset.cartRow = '';
                    row.className = 'rounded-lg bg-slate-50 p-3 dark:bg-slate-800/70';

                    const details = document.createElement('div');
                    details.className = 'flex items-start justify-between gap-3';
                    const name = document.createElement('span');
                    name.className = 'min-w-0 truncate text-sm font-medium';
                    name.textContent = item.name;
                    const lineTotal = document.createElement('span');
                    lineTotal.className = 'shrink-0 text-sm font-semibold';
                    lineTotal.textContent = formatPrice(item.price * item.quantity);
                    details.append(name, lineTotal);

                    const controls = document.createElement('div');
                    controls.className = 'mt-3 flex items-center justify-between gap-2';
                    const quantityControls = document.createElement('div');
                    quantityControls.className = 'flex items-center gap-2';

                    const decrease = document.createElement('button');
                    decrease.type = 'button';
                    decrease.dataset.cartAction = 'decrease';
                    decrease.dataset.productId = productId;
                    decrease.setAttribute('aria-label', `Decrease ${item.name} quantity`);
                    decrease.className = 'flex h-7 w-7 items-center justify-center rounded border border-slate-300 text-sm dark:border-slate-600';
                    decrease.textContent = '−';

                    const quantity = document.createElement('span');
                    quantity.className = 'min-w-5 text-center text-sm';
                    quantity.textContent = String(item.quantity);

                    const increase = document.createElement('button');
                    increase.type = 'button';
                    increase.dataset.cartAction = 'increase';
                    increase.dataset.productId = productId;
                    increase.disabled = item.quantity >= item.stock;
                    increase.setAttribute('aria-label', `Increase ${item.name} quantity`);
                    increase.className = 'flex h-7 w-7 items-center justify-center rounded border border-slate-300 text-sm disabled:opacity-40 dark:border-slate-600';
                    increase.textContent = '+';
                    quantityControls.append(decrease, quantity, increase);

                    const remove = document.createElement('button');
                    remove.type = 'button';
                    remove.dataset.cartAction = 'remove';
                    remove.dataset.productId = productId;
                    remove.className = 'text-xs font-medium text-red-600 hover:underline dark:text-red-400';
                    remove.textContent = 'Remove';
                    controls.append(quantityControls, remove);

                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = `items[${productId}]`;
                    input.value = String(item.quantity);
                    cartInputs.append(input);

                    row.append(details, controls);
                    cartItems.append(row);
                });

                emptyCart.classList.toggle('hidden', itemCount > 0);
                const taxAmount = Math.round(subtotal * taxRate) / 100;
                document.getElementById('cartCount').textContent = `${itemCount} ${itemCount === 1 ? 'item' : 'items'}`;
                document.getElementById('cartSubtotal').textContent = formatPrice(subtotal);
                document.getElementById('cartTax').textContent = formatPrice(taxAmount);
                document.getElementById('cartTotal').textContent = formatPrice(subtotal + taxAmount);
                completeSale.disabled = itemCount === 0;
            };

            const updateCreditFields = () => {
                const isCredit = paymentMethod.value === 'credit';
                customerField.classList.toggle('hidden', !isCredit);
                dueDateField.classList.toggle('hidden', !isCredit);
                customerSelect.required = isCredit;
            };

            productGrid.addEventListener('click', (event) => {
                const button = event.target.closest('[data-add-product]');
                if (!button) {
                    return;
                }

                const productId = button.dataset.productId;
                const existing = cart.get(productId);
                const stock = Number(button.dataset.productStock);

                if (existing) {
                    if (existing.quantity < stock) {
                        existing.quantity += 1;
                    }
                } else {
                    cart.set(productId, {
                        name: button.dataset.productName,
                        price: Number(button.dataset.productPrice),
                        quantity: 1,
                        stock,
                    });
                }

                renderCart();
            });

            cartItems.addEventListener('click', (event) => {
                const button = event.target.closest('[data-cart-action]');
                if (!button) {
                    return;
                }

                const productId = button.dataset.productId;
                const item = cart.get(productId);
                if (!item) {
                    return;
                }

                if (button.dataset.cartAction === 'remove' || (button.dataset.cartAction === 'decrease' && item.quantity === 1)) {
                    cart.delete(productId);
                } else if (button.dataset.cartAction === 'decrease') {
                    item.quantity -= 1;
                } else if (button.dataset.cartAction === 'increase' && item.quantity < item.stock) {
                    item.quantity += 1;
                }

                renderCart();
            });

            productSearch.addEventListener('input', () => {
                const searchTerm = productSearch.value.trim().toLowerCase();
                let visibleCount = 0;

                productGrid.querySelectorAll('[data-add-product]').forEach((button) => {
                    const matches = button.textContent.toLowerCase().includes(searchTerm);
                    button.classList.toggle('hidden', !matches);
                    visibleCount += matches ? 1 : 0;
                });

                noProductsMatch.classList.toggle('hidden', visibleCount > 0 || searchTerm === '');
            });

            paymentMethod.addEventListener('change', updateCreditFields);
            updateCreditFields();
            renderCart();
        });
    </script>
@endpush
