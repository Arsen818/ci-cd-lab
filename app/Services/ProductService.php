<?php

declare(strict_types=1);

namespace App\Services;

use App\Jobs\SendProductCreatedNotificationJob;
use App\Models\User;
use App\Models\WarehouseProduct;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class ProductService
{
    public function getPaginatedList(int $perPage = 10): LengthAwarePaginator
    {
        return WarehouseProduct::with(['category', 'suppliers', 'owner'])
            ->orderBy('id', 'desc')
            ->paginate($perPage);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createProduct(array $data, User $author): WarehouseProduct
    {
        $product = DB::transaction(function () use ($data, $author): WarehouseProduct {
            $product = WarehouseProduct::create([
                'user_id' => $author->id,
                'name' => $data['name'],
                'sku' => ! empty($data['sku']) ? $data['sku'] : 'SKU-'.strtoupper(Str::random(8)),
                'price' => $data['price'],
                'stock_quantity' => $data['stock_quantity'] ?? 0,
                'location_zone' => $data['location_zone'] ?? 'Zone-A1',
                'category_id' => $data['category_id'],
                'is_active' => (bool) ($data['is_active'] ?? true),
            ]);

            if (! empty($data['suppliers'])) {
                $product->suppliers()->sync($data['suppliers']);
            }

            return $product->load(['category', 'suppliers', 'owner']);
        });

        SendProductCreatedNotificationJob::dispatch($product);

        return $product;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateProduct(WarehouseProduct $product, array $data): WarehouseProduct
    {
        return DB::transaction(function () use ($product, $data): WarehouseProduct {
            $product->update([
                'name' => $data['name'],
                'sku' => $data['sku'] ?? $product->sku,
                'price' => $data['price'],
                'stock_quantity' => $data['stock_quantity'] ?? $product->stock_quantity,
                'location_zone' => $data['location_zone'] ?? $product->location_zone,
                'category_id' => $data['category_id'],
                'is_active' => array_key_exists('is_active', $data) ? (bool) $data['is_active'] : $product->is_active,
            ]);

            if (array_key_exists('suppliers', $data)) {
                $product->suppliers()->sync($data['suppliers'] ?? []);
            }

            return $product->load(['category', 'suppliers', 'owner']);
        });
    }

    public function deleteProduct(WarehouseProduct $product): void
    {
        DB::transaction(function () use ($product): void {
            $product->suppliers()->detach();
            $product->delete();
        });
    }

    public function calculateDiscountedPrice(float $price, float $discountPercent): float
    {
        if ($discountPercent < 0 || $discountPercent > 100) {
            throw new InvalidArgumentException('Відсоток знижки має бути в межах від 0 до 100.');
        }

        return round($price * (1 - $discountPercent / 100), 2);
    }
}
