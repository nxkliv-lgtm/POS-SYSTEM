<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    <script>
        if (localStorage.getItem('theme') === 'dark' ||
            (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 dark:bg-slate-950 dark:text-slate-100">
    <div class="min-h-screen md:flex">
        <aside class="hidden w-64 shrink-0 flex-col border-r border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900 md:flex">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 border-b border-slate-200 px-6 py-5 dark:border-slate-800">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-500 text-xl font-bold text-slate-950">{{ strtoupper(substr($storeSettings?->store_name ?? 'S', 0, 1)) }}</span>
                <span>
                    <span class="block max-w-40 truncate font-semibold tracking-wide">{{ $storeSettings?->store_name ?? 'ShopSync' }}</span>
                    <span class="block text-xs text-emerald-600 dark:text-emerald-400">PRO · POS SYSTEM</span>
                </span>
            </a>

            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-5" aria-label="Main navigation">
                <p class="px-3 pb-2 text-xs font-semibold uppercase tracking-wider text-slate-500">Workspace</p>
                <a
                    href="{{ route('dashboard') }}"
                    @class([
                        'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium',
                        'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' => request()->routeIs('dashboard'),
                        'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800' => ! request()->routeIs('dashboard'),
                    ])
                >
                    <span class="w-5 text-center" aria-hidden="true">▦</span>
                    Dashboard
                </a>
                <a
                    href="{{ route('sales.create') }}"
                    @class([
                        'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium',
                        'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' => request()->routeIs('sales.create', 'sales.store'),
                        'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800' => ! request()->routeIs('sales.create', 'sales.store'),
                    ])
                >
                    <span class="w-5 text-center" aria-hidden="true">▣</span>
                    POS Terminal
                </a>
                <a
                    href="{{ route('sales.index') }}"
                    @class([
                        'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm',
                        'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' => request()->routeIs('sales.index', 'sales.show'),
                        'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800' => ! request()->routeIs('sales.index', 'sales.show'),
                    ])
                >
                    <span class="w-5 text-center" aria-hidden="true">↻</span>
                    Sales History
                </a>

                @if (auth()->user()->role === 'admin')
                    <p class="px-3 pb-2 pt-6 text-xs font-semibold uppercase tracking-wider text-slate-500">Catalog</p>
                    <a
                        href="{{ route('products.index') }}"
                        @class([
                            'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium',
                            'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' => request()->routeIs('products.*'),
                            'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800' => ! request()->routeIs('products.*'),
                        ])
                    >
                        <span class="w-5 text-center" aria-hidden="true">◇</span>
                        Inventory
                    </a>
                    <a
                        href="{{ route('categories.index') }}"
                        @class([
                            'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium',
                            'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' => request()->routeIs('categories.*'),
                            'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800' => ! request()->routeIs('categories.*'),
                        ])
                    >
                        <span class="w-5 text-center" aria-hidden="true">▤</span>
                        Categories
                    </a>
                @endif

                <p class="px-3 pb-2 pt-6 text-xs font-semibold uppercase tracking-wider text-slate-500">Operations</p>
                @if (auth()->user()->role === 'admin')
                    @foreach ([
                        ['route' => 'expenses.index', 'pattern' => 'expenses.*', 'icon' => '$', 'label' => 'Expense Tracker'],
                        ['route' => 'maintenance-records.index', 'pattern' => 'maintenance-records.*', 'icon' => '⚙', 'label' => 'Maintenance'],
                        ['route' => 'settings.edit', 'pattern' => 'settings.*', 'icon' => '⚙', 'label' => 'Settings'],
                        ['route' => 'users.index', 'pattern' => 'users.*', 'icon' => '♙', 'label' => 'Team'],
                    ] as $module)
                        <a
                            href="{{ route($module['route']) }}"
                            @class([
                                'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium',
                                'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' => request()->routeIs($module['pattern']),
                                'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800' => ! request()->routeIs($module['pattern']),
                            ])
                        >
                            <span class="w-5 text-center" aria-hidden="true">{{ $module['icon'] }}</span>
                            {{ $module['label'] }}
                        </a>
                    @endforeach
                @endif
                @foreach ([
                    ['route' => 'customers.index', 'pattern' => 'customers.*', 'icon' => '♙', 'label' => 'Customers & Dues'],
                    ['route' => 'customer-requests.index', 'pattern' => 'customer-requests.*', 'icon' => '✉', 'label' => 'Customer Requests'],
                ] as $module)
                    <a
                        href="{{ route($module['route']) }}"
                        @class([
                            'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium',
                            'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' => request()->routeIs($module['pattern']),
                            'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800' => ! request()->routeIs($module['pattern']),
                        ])
                    >
                        <span class="w-5 text-center" aria-hidden="true">{{ $module['icon'] }}</span>
                        {{ $module['label'] }}
                    </a>
                @endforeach
                <a
                    href="{{ route('customer-dues.index') }}"
                    @class([
                        'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium',
                        'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' => request()->routeIs('customer-dues.*'),
                        'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800' => ! request()->routeIs('customer-dues.*'),
                    ])
                >
                    <span class="w-5 text-center" aria-hidden="true">◷</span>
                    Due payments
                </a>
            </nav>

            <div class="border-t border-slate-200 p-4 dark:border-slate-800">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-200 text-sm font-semibold dark:bg-slate-700">
                        {{ strtoupper(substr(auth()->user()?->name ?? 'SM', 0, 2)) }}
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-medium">{{ auth()->user()?->name ?? 'Store Manager' }}</span>
                        <span class="block text-xs capitalize text-slate-500">{{ auth()->user()->role }}</span>
                    </span>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-left text-sm hover:bg-slate-100 dark:border-slate-700 dark:hover:bg-slate-800">Sign out</button>
                </form>
            </div>
        </aside>

        <div class="min-w-0 flex-1">
            <header class="sticky top-0 z-10 border-b border-slate-200 bg-white/95 backdrop-blur dark:border-slate-800 dark:bg-slate-900/95">
                <div class="flex min-h-16 items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                    <div class="flex min-w-0 items-center gap-3">
                        <details class="relative md:hidden">
                            <summary class="cursor-pointer list-none rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700">
                                Menu
                            </summary>
                            <nav class="absolute left-0 top-12 z-20 w-56 rounded-lg border border-slate-200 bg-white p-2 shadow-lg dark:border-slate-700 dark:bg-slate-900" aria-label="Mobile navigation">
                                <a class="block rounded px-3 py-2 text-sm hover:bg-slate-100 dark:hover:bg-slate-800" href="{{ route('dashboard') }}">Dashboard</a>
                                <a class="block rounded px-3 py-2 text-sm hover:bg-slate-100 dark:hover:bg-slate-800" href="{{ route('sales.create') }}">POS Terminal</a>
                                <a class="block rounded px-3 py-2 text-sm hover:bg-slate-100 dark:hover:bg-slate-800" href="{{ route('sales.index') }}">Sales History</a>
                                @if (auth()->user()->role === 'admin')
                                    <a class="block rounded px-3 py-2 text-sm hover:bg-slate-100 dark:hover:bg-slate-800" href="{{ route('products.index') }}">Inventory</a>
                                    <a class="block rounded px-3 py-2 text-sm hover:bg-slate-100 dark:hover:bg-slate-800" href="{{ route('categories.index') }}">Categories</a>
                                    <a class="block rounded px-3 py-2 text-sm hover:bg-slate-100 dark:hover:bg-slate-800" href="{{ route('expenses.index') }}">Expense Tracker</a>
                                    <a class="block rounded px-3 py-2 text-sm hover:bg-slate-100 dark:hover:bg-slate-800" href="{{ route('maintenance-records.index') }}">Maintenance</a>
                                    <a class="block rounded px-3 py-2 text-sm hover:bg-slate-100 dark:hover:bg-slate-800" href="{{ route('settings.edit') }}">Settings</a>
                                    <a class="block rounded px-3 py-2 text-sm hover:bg-slate-100 dark:hover:bg-slate-800" href="{{ route('users.index') }}">Team</a>
                                @endif
                                <a class="block rounded px-3 py-2 text-sm hover:bg-slate-100 dark:hover:bg-slate-800" href="{{ route('customers.index') }}">Customers & Dues</a>
                                <a class="block rounded px-3 py-2 text-sm hover:bg-slate-100 dark:hover:bg-slate-800" href="{{ route('customer-dues.index') }}">Due payments</a>
                                <a class="block rounded px-3 py-2 text-sm hover:bg-slate-100 dark:hover:bg-slate-800" href="{{ route('customer-requests.index') }}">Customer Requests</a>
                                <form action="{{ route('logout') }}" method="POST" class="mt-2 border-t border-slate-200 pt-2 dark:border-slate-700">
                                    @csrf
                                    <button type="submit" class="w-full rounded px-3 py-2 text-left text-sm hover:bg-slate-100 dark:hover:bg-slate-800">Sign out</button>
                                </form>
                            </nav>
                        </details>
                        <h1 class="truncate text-lg font-semibold">@yield('page-title', 'ShopSync Pro')</h1>
                    </div>
                    <div class="flex shrink-0 items-center gap-3">
                        <span class="hidden text-sm text-slate-500 sm:inline">{{ config('app.currency_code') }}</span>
                        <button
                            id="themeToggle"
                            type="button"
                            class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm dark:border-slate-700 dark:text-slate-100"
                            aria-pressed="false"
                        >
                            Dark Mode
                        </button>
                    </div>
                </div>
            </header>

            <main class="mx-auto w-full max-w-[1600px] px-4 py-6 sm:px-6 lg:px-8">
                @if (session('success'))
                    <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-200" role="status">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-red-800 dark:border-red-900 dark:bg-red-950 dark:text-red-200" role="alert">
                        {{ session('error') }}
                    </div>
                @endif
                @yield('content')
            </main>

            @stack('scripts')
        </div>
    </div>
</body>
</html>
