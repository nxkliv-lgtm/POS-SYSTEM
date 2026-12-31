<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class StoreSetting extends Model
{
    protected $fillable = [
        'store_name',
        'store_email',
        'store_phone',
        'store_address',
        'currency_code',
        'currency_symbol',
        'tax_rate',
        'receipt_footer',
    ];

    protected function casts(): array
    {
        return [
            'tax_rate' => 'decimal:2',
        ];
    }

    public static function current(): ?self
    {
        return Cache::remember('store_settings.current', 60, static fn (): ?self => static::query()->first());
    }
}
