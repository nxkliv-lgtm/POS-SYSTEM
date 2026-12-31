<form
    action="{{ isset($product) ? route('products.update', $product) : route('products.store') }}"
    method="POST"
    enctype="multipart/form-data"
    class="space-y-4 rounded-lg border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900"
>
    @csrf
    @if (isset($product))
        @method('PUT')
    @endif

    <div>
        <label for="name" class="mb-1 block text-sm font-medium">Product Name</label>
        <input
            id="name"
            type="text"
            name="name"
            value="{{ old('name', $product->name ?? '') }}"
            required
            class="w-full rounded border border-slate-300 px-3 py-2 dark:border-slate-700 dark:bg-slate-800"
        >
        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="sku" class="mb-1 block text-sm font-medium">SKU</label>
        <input
            id="sku"
            type="text"
            name="sku"
            value="{{ old('sku', $product->sku ?? '') }}"
            class="w-full rounded border border-slate-300 px-3 py-2 dark:border-slate-700 dark:bg-slate-800"
        >
        @error('sku')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="category_id" class="mb-1 block text-sm font-medium">Category</label>
        <select
            id="category_id"
            name="category_id"
            required
            class="w-full rounded border border-slate-300 px-3 py-2 dark:border-slate-700 dark:bg-slate-800"
        >
            @foreach ($categories as $category)
                <option
                    value="{{ $category->id }}"
                    @selected(old('category_id', $product->category_id ?? '') == $category->id)
                >
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label for="cost" class="mb-1 block text-sm font-medium">Cost ({{ config('app.currency_symbol') }})</label>
            <input
                id="cost"
                type="number"
                step="0.01"
                min="0"
                name="cost"
                value="{{ old('cost', $product->cost ?? '0.00') }}"
                required
                class="w-full rounded border border-slate-300 px-3 py-2 dark:border-slate-700 dark:bg-slate-800"
            >
            @error('cost')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="price" class="mb-1 block text-sm font-medium">Price ({{ config('app.currency_symbol') }})</label>
            <input
                id="price"
                type="number"
                step="0.01"
                min="0"
                name="price"
                value="{{ old('price', $product->price ?? '') }}"
                required
                class="w-full rounded border border-slate-300 px-3 py-2 dark:border-slate-700 dark:bg-slate-800"
            >
            @error('price')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div>
            <label for="stock" class="mb-1 block text-sm font-medium">Stock</label>
            <input
                id="stock"
                type="number"
                min="0"
                name="stock"
                value="{{ old('stock', $product->stock ?? 0) }}"
                required
                class="w-full rounded border border-slate-300 px-3 py-2 dark:border-slate-700 dark:bg-slate-800"
            >
            @error('stock')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="reorder_level" class="mb-1 block text-sm font-medium">Reorder point</label>
            <input
                id="reorder_level"
                type="number"
                min="0"
                name="reorder_level"
                value="{{ old('reorder_level', $product->reorder_level ?? 0) }}"
                required
                class="w-full rounded border border-slate-300 px-3 py-2 dark:border-slate-700 dark:bg-slate-800"
            >
            @error('reorder_level')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="defective_stock" class="mb-1 block text-sm font-medium">Defective units</label>
            <input
                id="defective_stock"
                type="number"
                min="0"
                name="defective_stock"
                value="{{ old('defective_stock', $product->defective_stock ?? 0) }}"
                required
                class="w-full rounded border border-slate-300 px-3 py-2 dark:border-slate-700 dark:bg-slate-800"
            >
            @error('defective_stock')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <input type="hidden" name="is_active" value="0">
        <label class="inline-flex items-center gap-2 text-sm font-medium">
            <input
                type="checkbox"
                name="is_active"
                value="1"
                @checked(old('is_active', $product->is_active ?? true))
                class="rounded border-slate-300 text-emerald-600"
            >
            Product is active and available for sale
        </label>
    </div>

    <div>
        <label for="imageInput" class="mb-1 block text-sm font-medium">Product Image</label>
        <input
            id="imageInput"
            type="file"
            name="image"
            accept="image/*"
            class="w-full rounded border border-slate-300 px-3 py-2 dark:border-slate-700 dark:bg-slate-800"
        >
        @error('image')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
        <img
            id="imagePreview"
            src="{{ isset($product) && $product->image_url ? $product->image_url : '' }}"
            alt="Product image preview"
            class="mt-2 h-24 w-24 rounded object-cover {{ isset($product) && $product->image_url ? '' : 'hidden' }}"
        >
    </div>

    <button type="submit" class="rounded bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">
        {{ isset($product) ? 'Update Product' : 'Save Product' }}
    </button>
</form>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const imageInput = document.getElementById('imageInput');
            const imagePreview = document.getElementById('imagePreview');
            let previewUrl = null;

            if (!imageInput || !imagePreview) {
                return;
            }

            imageInput.addEventListener('change', (event) => {
                const [file] = event.target.files;

                if (!file) {
                    return;
                }

                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                }

                previewUrl = URL.createObjectURL(file);
                imagePreview.src = previewUrl;
                imagePreview.classList.remove('hidden');
            });
        });
    </script>
@endpush
