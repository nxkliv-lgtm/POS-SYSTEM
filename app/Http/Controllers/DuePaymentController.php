<?php

namespace App\Http\Controllers;

use App\Models\CustomerDue;
use App\Models\DuePayment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DuePaymentController extends Controller
{
    public function store(Request $request, CustomerDue $customerDue): RedirectResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:99999999.99'],
            'paid_at' => ['required', 'date'],
            'payment_method' => ['required', Rule::in(['cash', 'card', 'bank_transfer'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($data, $customerDue): void {
            $lockedDue = CustomerDue::query()->lockForUpdate()->findOrFail($customerDue->getKey());
            $amountCents = $this->toCents((string) $data['amount']);

            if ($amountCents > $lockedDue->remainingBalanceInCents()) {
                throw ValidationException::withMessages([
                    'amount' => 'The payment cannot exceed the remaining due balance.',
                ]);
            }

            DuePayment::create([
                'customer_due_id' => $lockedDue->id,
                'amount' => $data['amount'],
                'paid_at' => $data['paid_at'],
                'payment_method' => $data['payment_method'],
                'notes' => $data['notes'] ?? null,
            ]);

            $newPaidAmountCents = $this->toCents($lockedDue->amount_paid) + $amountCents;
            $lockedDue->amount_paid = $this->fromCents($newPaidAmountCents);
            $lockedDue->status = $newPaidAmountCents === $this->toCents($lockedDue->amount) ? 'paid' : 'partial';
            $lockedDue->save();
        });

        return redirect()->route('customer-dues.show', $customerDue)->with('success', 'Payment recorded.');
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
