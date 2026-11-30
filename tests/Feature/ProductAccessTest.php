<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_request_without_client_header_is_blocked_by_middleware(): void
    {
        $category = Category::factory()->create();

        $response = $this->postJson('/warehouse', [
            'category_id' => $category->id,
            'name' => 'Тестовий товар',
            'sku' => 'TEST-SKU-001',
            'price' => 1200.50,
            'stock_quantity' => 10,
            'location_zone' => 'Zone-A1',
        ]);

        $response->assertStatus(403)
            ->assertJson([
                'status' => 'access_denied',
            ]);
    }

    public function test_request_with_valid_header_passes_middleware(): void
    {
        $category = Category::factory()->create();

        $response = $this->withHeaders([
            'X-App-Client' => 'WarehouseScannerTerminal',
        ])->postJson('/warehouse', [
            'category_id' => $category->id,
            'name' => 'Тестовий товар',
            'sku' => 'TEST-SKU-002',
            'price' => 1200.50,
            'stock_quantity' => 10,
            'location_zone' => 'Zone-A1',
        ]);

        $response->assertStatus(201);
        $response->assertHeader('X-Security-Policy', 'Enforced');
    }
}
