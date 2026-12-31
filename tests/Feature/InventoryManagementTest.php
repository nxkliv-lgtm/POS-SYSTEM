<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class InventoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_current_sales_and_inventory_metrics(): void
    {
        $categoryId = $this->createCategory();
        Product::create([
            'category_id' => $categoryId,
            'name' => 'Low Stock Cable',
            'sku' => 'CAB-001',
            'cost' => '10.00',
            'price' => '24.00',
            'stock' => 2,
            'reorder_level' => 5,
            'defective_stock' => 1,
        ]);
        DB::table('sales')->insert([
            'invoice_no' => 'INV-1001',
            'subtotal' => '24.00',
            'tax' => '0.00',
            'total' => '24.00',
            'payment_method' => 'cash',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('$24.00')
            ->assertSee('$20.00')
            ->assertSee('1 transactions today')
            ->assertSee('Low Stock Cable')
            ->assertSee('2 left');
    }

    public function test_inventory_filters_by_search_and_low_stock_threshold(): void
    {
        $categoryId = $this->createCategory();
        Product::create([
            'category_id' => $categoryId,
            'name' => 'AA Battery Pack',
            'sku' => 'BAT-AA',
            'cost' => '1.00',
            'price' => '2.00',
            'stock' => 2,
            'reorder_level' => 5,
            'defective_stock' => 0,
        ]);
        Product::create([
            'category_id' => $categoryId,
            'name' => 'AAA Battery Pack',
            'sku' => 'BAT-AAA',
            'cost' => '1.00',
            'price' => '2.00',
            'stock' => 10,
            'reorder_level' => 5,
            'defective_stock' => 0,
        ]);

        $this->get(route('products.index', ['search' => 'Battery', 'low_stock' => '1']))
            ->assertOk()
            ->assertSee('AA Battery Pack')
            ->assertDontSee('AAA Battery Pack');
    }

    public function test_categories_can_be_created_and_categories_in_use_cannot_be_deleted(): void
    {
        $this->post(route('categories.store'), [
            'name' => 'Phone Accessories',
            'description' => 'Chargers and cables',
        ])->assertRedirectToRoute('categories.index');

        $categoryId = DB::table('categories')->where('slug', 'phone-accessories')->value('id');
        $this->assertNotNull($categoryId);

        Product::create([
            'category_id' => $categoryId,
            'name' => 'USB Cable',
            'sku' => 'USB-001',
            'cost' => '1.00',
            'price' => '3.00',
            'stock' => 10,
            'reorder_level' => 2,
            'defective_stock' => 0,
        ]);

        $this->from(route('categories.index'))
            ->delete(route('categories.destroy', $categoryId))
            ->assertRedirect(route('categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $categoryId, 'slug' => 'phone-accessories']);
    }

    private function createCategory(): int
    {
        return DB::table('categories')->insertGetId([
            'name' => 'Test Category',
            'slug' => 'test-category',
            'description' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
