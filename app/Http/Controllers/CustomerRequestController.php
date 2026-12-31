<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerRequest as CustomerRequestRecord;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CustomerRequestController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', 'in:new,in_progress,resolved,closed'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $requests = CustomerRequestRecord::query()
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->where(function ($requestQuery) use ($search): void {
                    $requestQuery
                        ->where('customer_name', 'like', "%{$search}%")
                        ->orWhere('subject', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $newCount = CustomerRequestRecord::query()->where('status', 'new')->count();
        $inProgressCount = CustomerRequestRecord::query()->where('status', 'in_progress')->count();

        return view('customer-requests.index', compact('requests', 'filters', 'newCount', 'inProgressCount'));
    }

    public function create(): View
    {
        $customers = Customer::query()->orderBy('name')->get(['id', 'name', 'phone', 'email']);

        return view('customer-requests.create', compact('customers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules(false));
        $data['status'] = 'new';

        CustomerRequestRecord::create($data);

        return redirect()->route('customer-requests.index')->with('success', 'Customer request recorded.');
    }

    public function edit(CustomerRequestRecord $customerRequest): View
    {
        $customers = Customer::query()->orderBy('name')->get(['id', 'name', 'phone', 'email']);

        return view('customer-requests.edit', compact('customerRequest', 'customers'));
    }

    public function update(Request $request, CustomerRequestRecord $customerRequest): RedirectResponse
    {
        $customerRequest->update($request->validate($this->rules(true)));

        return redirect()->route('customer-requests.index')->with('success', 'Customer request updated.');
    }

    public function destroy(CustomerRequestRecord $customerRequest): RedirectResponse
    {
        $customerRequest->delete();

        return redirect()->route('customer-requests.index')->with('success', 'Customer request deleted.');
    }

    private function rules(bool $updating): array
    {
        return [
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:3000'],
            'status' => [$updating ? 'required' : 'sometimes', 'in:new,in_progress,resolved,closed'],
            'response_notes' => ['nullable', 'string', 'max:3000'],
        ];
    }
}
