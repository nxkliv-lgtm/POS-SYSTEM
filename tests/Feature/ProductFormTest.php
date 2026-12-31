<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_add_and_edit_forms_support_multipart_image_uploads(): void
    {
        $categoryId = $this->createCategory();
        Storage::fake('public');
        Storage::disk('public')->put('products/preview.png', 'image-content');

        $product = Product::create([
            'category_id' => $categoryId,
            'name' => 'Coffee',
            'sku' => 'COF-001',
            'price' => 3.5,
            'stock' => 10,
            'image' => 'products/preview.png',
        ]);

        $this->get(route('products.create'))
            ->assertOk()
            ->assertSeeHtml('enctype="multipart/form-data"')
            ->assertSeeHtml('id="imageInput"')
            ->assertSee('URL.createObjectURL');

        $this->get(route('products.edit', $product))
            ->assertOk()
            ->assertSeeHtml('enctype="multipart/form-data"')
            ->assertSeeHtml('name="_method" value="PUT"')
            ->assertSee('products/preview.png');
    }

    public function test_product_image_is_stored_when_product_is_created(): void
    {
        $categoryId = $this->createCategory();
        Storage::fake('public');

        $response = $this->post(route('products.store'), [
            'category_id' => $categoryId,
            'name' => 'Tea',
            'sku' => 'TEA-001',
            'cost' => '1.00',
            'price' => '2.50',
            'stock' => 5,
            'reorder_level' => 2,
            'defective_stock' => 0,
            'image' => UploadedFile::fake()->image('tea.png'),
        ]);

        $response->assertRedirectToRoute('products.index');
        $this->assertDatabaseHas('products', ['name' => 'Tea', 'sku' => 'TEA-001']);

        $product = Product::query()->where('sku', 'TEA-001')->firstOrFail();
        Storage::disk('public')->assertExists($product->image);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Tea')
            ->assertSee(config('app.currency_symbol').'2.50');
    }

    public function test_editing_a_product_replaces_its_existing_image(): void
    {
        $categoryId = $this->createCategory();
        Storage::fake('public');
        Storage::disk('public')->put('products/current.png', 'old-image');

        $product = Product::create([
            'category_id' => $categoryId,
            'name' => 'Coffee',
            'sku' => 'COF-001',
            'cost' => '1.25',
            'price' => 3.5,
            'stock' => 10,
            'reorder_level' => 5,
            'defective_stock' => 0,
            'image' => 'products/current.png',
        ]);

        $response = $this->post(route('products.update', $product), [
            '_method' => 'PUT',
            'category_id' => $categoryId,
            'name' => 'Coffee',
            'sku' => 'COF-001',
            'cost' => '1.25',
            'price' => '4.00',
            'stock' => 12,
            'reorder_level' => 5,
            'defective_stock' => 0,
            'image' => UploadedFile::fake()->image('new-coffee.png'),
        ]);

        $response->assertRedirectToRoute('products.index');
        Storage::disk('public')->assertMissing('products/current.png');
        Storage::disk('public')->assertExists($product->fresh()->image);
    }

    public function test_editing_product_without_new_image_preserves_current_image(): void
    {
        $categoryId = $this->createCategory();
        Storage::fake('public');
        Storage::disk('public')->put('products/current.png', 'current-image');

        $product = Product::create([
            'category_id' => $categoryId,
            'name' => 'Coffee',
            'sku' => 'COF-002',
            'cost' => '1.25',
            'price' => '3.50',
            'stock' => 10,
            'reorder_level' => 5,
            'defective_stock' => 0,
            'image' => 'products/current.png',
        ]);

        $this->put(route('products.update', $product), [
            'category_id' => $categoryId,
            'name' => 'Coffee',
            'sku' => 'COF-002',
            'cost' => '1.25',
            'price' => '3.75',
            'stock' => 10,
            'reorder_level' => 5,
            'defective_stock' => 0,
        ])->assertRedirectToRoute('products.index');

        $this->assertSame('products/current.png', $product->fresh()->image);
        Storage::disk('public')->assertExists('products/current.png');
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
