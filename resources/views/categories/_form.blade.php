<form
    action="{{ isset($category) ? route('categories.update', $category) : route('categories.store') }}"
    method="POST"
    class="max-w-2xl space-y-4 rounded-xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900"
>
    @csrf
    @if (isset($category))
        @method('PUT')
    @endif

    <div>
        <label for="name" class="mb-1 block text-sm font-medium">Name</label>
        <input
            id="name"
            type="text"
            name="name"
            value="{{ old('name', $category->name ?? '') }}"
            required
            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950"
        >
        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="mb-1 block text-sm font-medium">Description</label>
        <textarea
            id="description"
            name="description"
            rows="3"
            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950"
        >{{ old('description', $category->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit" class="rounded-lg bg-emerald-500 px-4 py-2 font-semibold text-slate-950 hover:bg-emerald-400">
        {{ isset($category) ? 'Save changes' : 'Create category' }}
    </button>
</form>
