<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\WarehouseProduct;
use Illuminate\Support\Facades\DB;

class WarehouseProductService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function createProduct(array $data): WarehouseProduct
    {
        return DB::transaction(function () use ($data): WarehouseProduct {
            $suppliers = $data['suppliers'] ?? [];

            $product = WarehouseProduct::create([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'sku' => $data['sku'],
                'price' => (float) $data['price'],
                'stock_quantity' => (int) ($data['stock_quantity'] ?? 0),
                'location_zone' => $data['location_zone'] ?? 'Zone-A1',
                'is_active' => (bool) ($data['is_active'] ?? true),
            ]);

            if (! empty($suppliers)) {
                $product->suppliers()->sync($suppliers);
            }

            return $product->load(['category:id,name,slug', 'suppliers:id,name']);
        });
    }
}
