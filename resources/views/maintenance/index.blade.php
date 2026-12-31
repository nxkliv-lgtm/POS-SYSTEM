@extends('layouts.app')
@section('title', 'Maintenance')
@section('page-title', 'Maintenance')
@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div><p class="text-sm font-medium text-emerald-600 dark:text-emerald-400">STORE OPERATIONS</p><h2 class="mt-1 text-2xl font-semibold">Maintenance</h2><p class="mt-1 text-sm text-slate-500">Schedule service and keep a maintenance history for store equipment.</p></div>
        <a href="{{ route('maintenance-records.create') }}" class="rounded-lg bg-emerald-500 px-4 py-2 text-sm font-semibold text-slate-950">Schedule maintenance</a>
    </div>
    <section class="mb-5 grid gap-4 sm:grid-cols-3">
        <article class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900"><p class="text-sm text-slate-500">Scheduled</p><p class="mt-2 text-2xl font-semibold">{{ number_format($scheduledCount) }}</p></article>
        <article class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900"><p class="text-sm text-slate-500">In progress</p><p class="mt-2 text-2xl font-semibold">{{ number_format($inProgressCount) }}</p></article>
        <article class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900"><p class="text-sm text-slate-500">Completed this month</p><p class="mt-2 text-2xl font-semibold">@price($monthCost)</p></article>
    </section>
    <form method="GET" action="{{ route('maintenance-records.index') }}" class="mb-4 flex flex-wrap gap-2">
        <label class="sr-only" for="maintenanceSearch">Search maintenance records</label><input id="maintenanceSearch" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Asset or service provider" class="min-w-56 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-950">
        <label class="sr-only" for="maintenanceStatus">Filter by status</label><select id="maintenanceStatus" name="status" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-950"><option value="">All statuses</option>@foreach (['scheduled' => 'Scheduled', 'in_progress' => 'In progress', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $value => $label)<option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>@endforeach</select>
        <button class="rounded-lg border border-slate-300 px-4 py-2 text-sm dark:border-slate-700">Filter</button>
    </form>
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="overflow-x-auto"><table class="w-full min-w-[900px] text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500 dark:bg-slate-800/70"><tr><th class="px-5 py-3">Asset / type</th><th class="px-5 py-3">Schedule</th><th class="px-5 py-3">Provider</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Cost</th><th class="px-5 py-3">Actions</th></tr></thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                @forelse ($records as $record)
                    <tr>
                        <td class="px-5 py-4"><span class="block font-medium">{{ $record->asset_name }}</span><span class="block text-xs capitalize text-slate-500">{{ $record->maintenance_type }} · {{ $record->description }}</span></td>
                        <td class="px-5 py-4 text-slate-500">{{ $record->scheduled_date?->format('M j, Y') ?? 'Not scheduled' }}@if ($record->completed_date)<span class="block text-xs">Done {{ $record->completed_date->format('M j') }}</span>@endif</td>
                        <td class="px-5 py-4">{{ $record->service_provider ?: '—' }}</td>
                        <td class="px-5 py-4"><span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium dark:bg-slate-800">{{ str_replace('_', ' ', ucfirst($record->status)) }}</span></td>
                        <td class="px-5 py-4 text-right">@price($record->cost)</td>
                        <td class="px-5 py-4"><div class="flex gap-3"><a href="{{ route('maintenance-records.edit', $record) }}" class="font-medium text-emerald-700 hover:underline dark:text-emerald-300">Edit</a><form action="{{ route('maintenance-records.destroy', $record) }}" method="POST" onsubmit="return confirm('Delete this maintenance record?')">@csrf @method('DELETE')<button class="font-medium text-red-600 hover:underline dark:text-red-400">Delete</button></form></div></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-12 text-center text-slate-500">No maintenance records found.</td></tr>
                @endforelse
            </tbody>
        </table></div>
        <div class="border-t border-slate-200 px-5 py-3 dark:border-slate-800">{{ $records->links() }}</div>
    </div>
@endsection
