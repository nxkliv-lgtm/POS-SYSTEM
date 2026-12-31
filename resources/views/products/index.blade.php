@extends('layouts.app')

@section('title', 'Inventory')
@section('page-title', 'Inventory')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-emerald-600 dark:text-emerald-400">CATALOG</p>
            <h2 class="mt-1 text-2xl font-semibold">Inventory Management</h2>
            <p class="mt-1 text-sm text-slate-500">Manage products, stock levels, and reorder points.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('categories.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium hover:bg-slate-100 dark:border-slate-700 dark:hover:bg-slate-800">
                Categories
            </a>
            <a href="{{ route('products.create') }}" class="rounded-lg bg-emerald-500 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-emerald-400">
                Add Product
            </a>
        </div>
    </div>

    <div class="mb-5 grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500">Products</p>
            <p class="mt-2 text-2xl font-semibold">{{ $productCount }}</p>
        </div>
        <a href="{{ route('products.index', ['low_stock' => 1]) }}" class="rounded-xl border border-amber-200 bg-amber-50 p-4 dark:border-amber-900/70 dark:bg-amber-950/40">
            <p class="text-sm text-amber-800 dark:text-amber-200">Low stock</p>
            <p class="mt-2 text-2xl font-semibold text-amber-900 dark:text-amber-100">{{ $lowStockCount }}</p>
        </a>
        <a href="{{ route('categories.index') }}" class="rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500">Product categories</p>
            <p class="mt-2 text-sm font-medium text-emerald-700 dark:text-emerald-300">Manage categories <span aria-hidden="true">→</span></p>
        </a>
    </div>

    <form method="GET" action="{{ route('products.index') }}" class="mb-4 grid gap-3 rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900 md:grid-cols-[minmax(12rem,1fr)_14rem_auto_auto]">
        <label class="sr-only" for="search">Search products</label>
        <input
            id="search"
            type="search"
            name="search"
            value="{{ $filters['search'] ?? '' }}"
            placeholder="Search products or SKU..."
            class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-950"
        >
        <label class="sr-only" for="category">Filter by category</label>
        <select id="category" name="category" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-950">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) $selectedCategory === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <label class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
            <input type="checkbox" name="low_stock" value="1" @checked(request()->boolean('low_stock')) class="rounded border-slate-300 text-emerald-600">
            Low stock only
        </label>
        <div class="flex gap-2">
            <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700 dark:bg-emerald-500 dark:text-slate-950 dark:hover:bg-emerald-400">
                Filter
            </button>
            <a href="{{ route('products.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium hover:bg-slate-100 dark:border-slate-700 dark:hover:bg-slate-800">
                Reset
            </a>
        </div>
    </form>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500 dark:bg-slate-800/70">
                    <tr>
                        <th scope="col" class="px-4 py-3">Product / SKU</th>
                        <th scope="col" class="px-4 py-3">Category</th>
                        <th scope="col" class="px-4 py-3 text-right">Cost</th>
                        <th scope="col" class="px-4 py-3 text-right">Selling</th>
                        <th scope="col" class="px-4 py-3 text-right">Stock</th>
                        <th scope="col" class="px-4 py-3 text-right">Reorder</th>
                        <th scope="col" class="px-4 py-3 text-right">Defective</th>
                        <th scope="col" class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse ($products as $product)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50">
                            <td class="px-4 py-3">
                                <span class="block font-medium">{{ $product->name }}</span>
                                <span class="mt-0.5 block text-xs text-slate-500">
                                    {{ $product->sku ?: 'No SKU' }}
                                    @unless ($product->is_active)
                                        <span class="ml-1 rounded bg-slate-100 px-1.5 py-0.5 text-[10px] uppercase dark:bg-slate-800">Archived</span>
                                    @endunless
                                </span>
                            </td>
                            <td class="px-4 py-3">{{ $product->category->name }}</td>
                            <td class="px-4 py-3 text-right">@price($product->cost)</td>
                            <td class="px-4 py-3 text-right font-medium">@price($product->price)</td>
                            <td class="px-4 py-3 text-right">
                                <span @class([
                                    'font-medium',
                                    'text-amber-700 dark:text-amber-300' => $product->reorder_level > 0 && $product->stock <= $product->reorder_level,
                                ])>
                                    {{ $product->stock }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">{{ $product->reorder_level ?: '—' }}</td>
                            <td class="px-4 py-3 text-right">{{ $product->defective_stock ?: '—' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('products.edit', $product) }}" class="font-medium text-emerald-700 hover:underline dark:text-emerald-300">
                                        Edit
                                    </a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete this product?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-medium text-red-600 hover:underline dark:text-red-400">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center">
                                <p class="font-medium">No products match these filters.</p>
                                <p class="mt-1 text-sm text-slate-500">Try another search or add a product to your catalog.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 px-4 py-3 dark:border-slate-800">
            {{ $products->links() }}
        </div>
    </div>
@endsection
