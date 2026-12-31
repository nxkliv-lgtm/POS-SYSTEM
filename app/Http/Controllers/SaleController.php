<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerDue;
use App\Models\Product;
use App\Models\Sale;
use App\Models\StoreSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index(): View
    {
        $sales = Sale::query()
            ->with('customer')
            ->withCount('items')
            ->latest()
            ->paginate(15);

        return view('sales.index', compact('sales'));
    }

    public function create(): View
    {
        $products = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();
        $customers = Customer::query()->orderBy('name')->get(['id', 'name', 'phone']);
        $taxRate = (float) (StoreSetting::current()?->tax_rate ?? 0);

        return view('sales.create', compact('products', 'customers', 'taxRate'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*' => ['required', 'integer', 'min:1'],
            'payment_method' => ['required', Rule::in(['cash', 'card', 'bank_transfer', 'credit'])],
            'customer_id' => [
                Rule::requiredIf($request->input('payment_method') === 'credit'),
                'nullable',
                'integer',
                'exists:customers,id',
            ],
            'due_date' => ['nullable', 'date'],
        ]);

        $quantities = [];
        foreach ($data['items'] as $productId => $quantity) {
            $validatedProductId = filter_var($productId, FILTER_VALIDATE_INT);

            if ($validatedProductId === false || $validatedProductId < 1 || isset($quantities[$validatedProductId])) {
                throw ValidationException::withMessages([
                    'items' => 'The cart contains an invalid product.',
                ]);
            }

            $quantities[$validatedProductId] = (int) $quantity;
        }

        $sale = DB::transaction(function () use ($data, $quantities): Sale {
            $products = Product::query()
                ->whereIn('id', array_keys($quantities))
                ->where('is_active', true)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== count($quantities)) {
                throw ValidationException::withMessages([
                    'items' => 'One or more products are no longer available.',
                ]);
            }

            $customer = null;
            if (! empty($data['customer_id'])) {
                $customer = Customer::query()->lockForUpdate()->find($data['customer_id']);

                if ($customer === null) {
                    throw ValidationException::withMessages([
                        'customer_id' => 'The selected customer is no longer available.',
                    ]);
                }
            }

            $subtotalCents = 0;
            foreach ($quantities as $productId => $quantity) {
                $product = $products->get($productId);

                if ($quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'items' => "There is not enough stock for {$product->name}.",
                    ]);
                }

                $subtotalCents += $this->toCents($product->price) * $quantity;
            }

            $subtotal = $this->fromCents($subtotalCents);
            $taxRate = (float) (StoreSetting::current()?->tax_rate ?? 0);
            $taxBasisPoints = (int) round($taxRate * 100);
            $taxCents = intdiv(($subtotalCents * $taxBasisPoints) + 5000, 10000);
            $total = $this->fromCents($subtotalCents + $taxCents);
            $sale = Sale::create([
                'invoice_no' => 'INV-'.Str::upper((string) Str::ulid()),
                'customer_id' => $customer?->id,
                'subtotal' => $subtotal,
                'tax' => $this->fromCents($taxCents),
                'total' => $total,
                'payment_method' => $data['payment_method'],
            ]);

            foreach ($quantities as $productId => $quantity) {
                $product = $products->get($productId);
                $unitPriceCents = $this->toCents($product->price);

                $sale->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                    'line_total' => $this->fromCents($unitPriceCents * $quantity),
                ]);

                $product->decrement('stock', $quantity);
            }

            if ($data['payment_method'] === 'credit') {
                CustomerDue::create([
                    'customer_id' => $customer->id,
                    'sale_id' => $sale->id,
                    'description' => 'Credit sale '.$sale->invoice_no,
                    'amount' => $total,
                    'amount_paid' => '0.00',
                    'due_date' => $data['due_date'] ?? null,
                    'status' => 'open',
                ]);
            }

            return $sale;
        });

        return redirect()->route('sales.show', $sale)->with('success', 'Sale completed.');
    }

    public function show(Sale $sale): View
    {
        $sale->load(['customer', 'items.product']);
        $storeSettings = StoreSetting::current();

        return view('sales.show', compact('sale', 'storeSettings'));
    }

    private function toCents(string $amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '0');

        return ((int) $whole * 100) + (int) str_pad(substr($fraction, 0, 2), 2, '0');
    }

    private function fromCents(int $amount): string
    {
        return intdiv($amount, 100).'.'.str_pad((string) ($amount % 100), 2, '0', STR_PAD_LEFT);
    }
}
