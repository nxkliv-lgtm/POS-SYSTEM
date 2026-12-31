<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerDue;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerDueController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', 'in:open,partial,paid'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $query = CustomerDue::query()
            ->with('customer')
            ->withCount('payments')
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->whereHas('customer', fn ($customerQuery) => $customerQuery->where('name', 'like', "%{$search}%"));
            });

        $outstandingAmount = CustomerDue::query()
            ->whereIn('status', ['open', 'partial'])
            ->sum(DB::raw('amount - amount_paid'));
        $openDueCount = CustomerDue::query()->whereIn('status', ['open', 'partial'])->count();
        $dues = $query->orderByRaw("CASE WHEN status = 'paid' THEN 1 ELSE 0 END")
            ->orderByRaw('due_date IS NULL')
            ->orderBy('due_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('customer-dues.index', compact('dues', 'filters', 'outstandingAmount', 'openDueCount'));
    }

    public function create(): View
    {
        $customers = Customer::query()->orderBy('name')->get(['id', 'name', 'phone']);

        return view('customer-dues.create', compact('customers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:99999999.99'],
            'due_date' => ['nullable', 'date'],
        ]);
        $data['amount_paid'] = '0.00';
        $data['status'] = 'open';

        CustomerDue::create($data);

        return redirect()->route('customer-dues.index')->with('success', 'Customer due recorded.');
    }

    public function show(CustomerDue $customerDue): View
    {
        $customerDue->load(['customer', 'sale', 'payments' => fn ($query) => $query->latest('paid_at')]);

        return view('customer-dues.show', compact('customerDue'));
    }

    public function edit(CustomerDue $customerDue): View
    {
        return view('customer-dues.edit', compact('customerDue'));
    }

    public function update(Request $request, CustomerDue $customerDue): RedirectResponse
    {
        $data = $request->validate([
            'description' => ['required', 'string', 'max:255'],
            'amount' => [$customerDue->sale_id ? 'prohibited' : 'required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:99999999.99'],
            'due_date' => ['nullable', 'date'],
        ]);

        if (isset($data['amount']) && $this->toCents((string) $data['amount']) < $this->toCents($customerDue->amount_paid)) {
            return back()->withErrors(['amount' => 'The due amount cannot be less than the payments already received.'])->withInput();
        }

        $customerDue->fill($data);
        $customerDue->status = $customerDue->remainingBalanceInCents() === 0
            ? 'paid'
            : ($this->toCents($customerDue->amount_paid) > 0 ? 'partial' : 'open');
        $customerDue->save();

        return redirect()->route('customer-dues.show', $customerDue)->with('success', 'Due record updated.');
    }

    public function destroy(CustomerDue $customerDue): RedirectResponse
    {
        if ($customerDue->sale_id !== null || $customerDue->payments()->exists()) {
            return back()->with('error', 'Dues linked to sales or payments cannot be deleted.');
        }

        $customerDue->delete();

        return redirect()->route('customer-dues.index')->with('success', 'Due record deleted.');
    }

    private function toCents(string $amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '0');

        return ((int) $whole * 100) + (int) str_pad(substr($fraction, 0, 2), 2, '0');
    }
}
