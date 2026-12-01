<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Supplier;
use App\Models\User;
use App\Models\WarehouseProduct;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_page_displays_entities(): void
    {
        $category = Category::factory()->create(['name' => 'Опалювальна техніка']);
        $supplier = Supplier::factory()->create(['name' => 'ТОВ Теплопостач']);
        $product = WarehouseProduct::factory()->create([
            'category_id' => $category->id,
            'name' => 'Унікальний Тестовий Товар',
        ]);
        $product->suppliers()->attach($supplier->id);

        $response = $this->get('/catalog');

        $response->assertStatus(200)
            ->assertSee('Унікальний Тестовий Товар')
            ->assertSee('Опалювальна техніка')
            ->assertSee('ТОВ Теплопостач');
    }

    public function test_create_form_validates_input(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/catalog', [
            'name' => '',
            'price' => 'invalid',
        ]);

        $response->assertSessionHasErrors(['name', 'price']);
    }

    public function test_can_create_update_and_delete_product_via_forms(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $supplier = Supplier::factory()->create();

        $storeResponse = $this->actingAs($user)->post('/catalog', [
            'name' => 'Насос циркуляційний',
            'sku' => 'PUMP-777',
            'price' => 4500.00,
            'stock_quantity' => 15,
            'location_zone' => 'Zone-B2',
            'category_id' => $category->id,
            'suppliers' => [$supplier->id],
            'is_active' => 1,
        ]);

        $storeResponse->assertRedirect('/catalog');
        $this->assertDatabaseHas('products', [
            'sku' => 'PUMP-777',
            'user_id' => $user->id,
        ]);

        $product = WarehouseProduct::where('sku', 'PUMP-777')->firstOrFail();

        $updateResponse = $this->actingAs($user)->put("/catalog/{$product->id}", [
            'name' => 'Насос циркуляційний PRO',
            'sku' => 'PUMP-777',
            'price' => 4900.00,
            'stock_quantity' => 12,
            'location_zone' => 'Zone-B2',
            'category_id' => $category->id,
            'suppliers' => [],
        ]);

        $updateResponse->assertRedirect('/catalog');
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Насос циркуляційний PRO',
        ]);

        $deleteResponse = $this->actingAs($user)->delete("/catalog/{$product->id}");

        $deleteResponse->assertRedirect('/catalog');
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
