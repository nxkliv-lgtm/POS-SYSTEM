<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class PriceDirectiveTest extends TestCase
{
    public function test_price_directive_uses_configured_symbol_and_two_decimal_places(): void
    {
        config(['app.currency_symbol' => 'USD ']);

        $formattedPrice = Blade::render('@price(1234.5)');

        $this->assertSame('USD 1,234.50', $formattedPrice);
    }
}
