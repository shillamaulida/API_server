<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    // ────────────────────────────────────────────────
    // INDEX
    // ────────────────────────────────────────────────

    public function test_can_list_products(): void
    {
        Product::factory(5)->create();

        $response = $this->getJson('/api/products');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [['id', 'name', 'price', 'stock', 'category', 'is_active']],
                'links',
                'meta',
            ]);
    }

    public function test_can_search_products(): void
    {
        Product::factory()->create(['name' => 'Laptop Asus']);
        Product::factory()->create(['name' => 'Mouse Wireless']);

        $response = $this->getJson('/api/products?search=Laptop');

        $response->assertOk()
            ->assertJsonCount(1, 'data');
    }

    public function test_can_filter_products_by_category(): void
    {
        Product::factory(3)->create(['category' => 'electronics']);
        Product::factory(2)->create(['category' => 'fashion']);

        $response = $this->getJson('/api/products?category=electronics');

        $response->assertOk()
            ->assertJsonCount(3, 'data');
    }

    // ────────────────────────────────────────────────
    // STORE
    // ────────────────────────────────────────────────

    public function test_can_create_product(): void
    {
        $payload = [
            'name'        => 'Produk Baru',
            'description' => 'Deskripsi produk baru',
            'price'       => 500000,
            'stock'       => 10,
            'category'    => 'electronics',
            'is_active'   => true,
        ];

        $response = $this->postJson('/api/products', $payload);

        $response->assertCreated()
            ->assertJsonFragment(['name' => 'Produk Baru']);

        $this->assertDatabaseHas('products', ['name' => 'Produk Baru']);
    }

    public function test_create_product_validates_required_fields(): void
    {
        $response = $this->postJson('/api/products', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'price', 'stock', 'category']);
    }

    public function test_create_product_rejects_negative_price(): void
    {
        $response = $this->postJson('/api/products', [
            'name'     => 'Test',
            'price'    => -100,
            'stock'    => 1,
            'category' => 'electronics',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['price']);
    }

    // ────────────────────────────────────────────────
    // SHOW
    // ────────────────────────────────────────────────

    public function test_can_show_product(): void
    {
        $product = Product::factory()->create();

        $response = $this->getJson("/api/products/{$product->id}");

        $response->assertOk()
            ->assertJsonFragment(['id' => $product->id]);
    }

    public function test_show_returns_404_for_unknown_product(): void
    {
        $response = $this->getJson('/api/products/9999');

        $response->assertNotFound();
    }

    // ────────────────────────────────────────────────
    // UPDATE
    // ────────────────────────────────────────────────

    public function test_can_update_product(): void
    {
        $product = Product::factory()->create(['name' => 'Old Name']);

        $response = $this->putJson("/api/products/{$product->id}", [
            'name' => 'New Name',
        ]);

        $response->assertOk()
            ->assertJsonFragment(['name' => 'New Name']);

        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'New Name']);
    }

    public function test_can_partial_update_product(): void
    {
        $product = Product::factory()->create(['stock' => 10]);

        $response = $this->patchJson("/api/products/{$product->id}", [
            'stock' => 20,
        ]);

        $response->assertOk()
            ->assertJsonFragment(['stock' => 20]);
    }

    // ────────────────────────────────────────────────
    // DESTROY
    // ────────────────────────────────────────────────

    public function test_can_delete_product(): void
    {
        $product = Product::factory()->create();

        $response = $this->deleteJson("/api/products/{$product->id}");

        $response->assertOk()
            ->assertJsonFragment(['message' => 'Product deleted successfully.']);

        $this->assertSoftDeleted('products', ['id' => $product->id]);
    }

    public function test_delete_returns_404_for_unknown_product(): void
    {
        $response = $this->deleteJson('/api/products/9999');

        $response->assertNotFound();
    }
}
