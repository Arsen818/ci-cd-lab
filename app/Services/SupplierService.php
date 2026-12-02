<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Supplier;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class SupplierService
{
    public function getPaginatedList(int $perPage = 10): LengthAwarePaginator
    {
        return Supplier::withCount('products')
            ->orderBy('name')
            ->paginate($perPage);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createSupplier(array $data): Supplier
    {
        return DB::transaction(function () use ($data): Supplier {
            $supplier = Supplier::create([
                'name' => $data['name'],
                'contact_email' => $data['contact_email'] ?? null,
                'phone' => $data['phone'] ?? null,
            ]);

            if (! empty($data['products'])) {
                $supplier->products()->sync($data['products']);
            }

            return $supplier->load('products');
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateSupplier(Supplier $supplier, array $data): Supplier
    {
        return DB::transaction(function () use ($supplier, $data): Supplier {
            $supplier->update([
                'name' => $data['name'],
                'contact_email' => $data['contact_email'] ?? null,
                'phone' => $data['phone'] ?? null,
            ]);

            if (array_key_exists('products', $data)) {
                $supplier->products()->sync($data['products'] ?? []);
            }

            return $supplier->load('products');
        });
    }

    public function deleteSupplier(Supplier $supplier): void
    {
        DB::transaction(function () use ($supplier): void {
            $supplier->products()->detach();
            $supplier->delete();
        });
    }
}
