<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Jobs\SendProductCreatedNotificationJob;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProductCrudRefactoringTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_product_with_suppliers_and_dispatch_job(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $category = Category::factory()->create();
        $suppliers = Supplier::factory()->count(2)->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/v1/products', [
            'name' => 'Котел двоконтурний Ariston',
            'price' => 24500.50,
            'category_id' => $category->id,
            'suppliers' => $suppliers->pluck('id')->toArray(),
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Котел двоконтурний Ariston');

        $this->assertDatabaseHas('products', [
            'name' => 'Котел двоконтурний Ariston',
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseCount('product_supplier', 2);

        Queue::assertPushed(SendProductCreatedNotificationJob::class);
    }

    public function test_web_and_api_controllers_produce_identical_database_state(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $category = Category::factory()->create();

        $webResponse = $this->actingAs($user)->post('/catalog', [
            'name' => 'Товар через Web',
            'price' => 500.00,
            'category_id' => $category->id,
        ]);

        $webResponse->assertRedirect();

        Sanctum::actingAs($user);

        $apiResponse = $this->postJson('/api/v1/products', [
            'name' => 'Товар через API',
            'price' => 750.00,
            'category_id' => $category->id,
        ]);

        $apiResponse->assertStatus(201);

        $this->assertDatabaseCount('products', 2);
        Queue::assertPushed(SendProductCreatedNotificationJob::class, 2);
    }
}
