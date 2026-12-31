<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $todaySales = Sale::query()->whereDate('created_at', today())->sum('total');
        $todaySaleCount = Sale::query()->whereDate('created_at', today())->count();
        $expensesThisMonth = Expense::query()
            ->whereBetween('expense_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
            ->sum('amount');
        $activeProductCount = Product::query()->where('is_active', true)->count();
        $inventoryValue = Product::query()
            ->where('is_active', true)
            ->selectRaw('COALESCE(SUM(cost * stock), 0) as inventory_value')
            ->value('inventory_value');
        $lowStockProducts = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->lowStock()
            ->orderBy('stock')
            ->limit(5)
            ->get();
        $lowStockCount = Product::query()
            ->where('is_active', true)
            ->lowStock()
            ->count();
        $recentSales = Sale::query()->with('customer')->latest()->limit(5)->get();

        $startDate = today()->subDays(6);
        $salesByDate = Sale::query()
            ->selectRaw('DATE(created_at) as sales_date, SUM(total) as amount')
            ->where('created_at', '>=', $startDate)
            ->groupBy('sales_date')
            ->pluck('amount', 'sales_date');

        $salesTrend = collect(range(6, 0))
            ->map(function (int $daysAgo) use ($salesByDate): array {
                $date = today()->subDays($daysAgo);
                $amount = (float) ($salesByDate[$date->toDateString()] ?? 0);

                return [
                    'label' => $date->format('D'),
                    'date' => $date->format('M j'),
                    'amount' => $amount,
                ];
            });
        $maxDailySales = max(1, (float) $salesTrend->max('amount'));
        $salesTrend = $salesTrend->map(function (array $day) use ($maxDailySales): array {
            $day['height'] = $day['amount'] > 0
                ? max(5, ($day['amount'] / $maxDailySales) * 100)
                : 0;

            return $day;
        });

        return view('dashboard.index', compact(
            'todaySales',
            'todaySaleCount',
            'expensesThisMonth',
            'activeProductCount',
            'inventoryValue',
            'lowStockProducts',
            'lowStockCount',
            'recentSales',
            'salesTrend',
        ));
    }
}
