<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomerDue extends Model
{
    protected $fillable = [
        'customer_id',
        'sale_id',
        'description',
        'amount',
        'amount_paid',
        'due_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'amount_paid' => 'decimal:2',
            'due_date' => 'date',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(DuePayment::class);
    }

    public function remainingBalanceInCents(): int
    {
        return $this->toCents($this->amount) - $this->toCents($this->amount_paid);
    }

    public function getRemainingBalanceAttribute(): string
    {
        $balance = $this->remainingBalanceInCents();

        return intdiv($balance, 100).'.'.str_pad((string) ($balance % 100), 2, '0', STR_PAD_LEFT);
    }

    private function toCents(string $amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '0');

        return ((int) $whole * 100) + (int) str_pad(substr($fraction, 0, 2), 2, '0');
    }
}
