<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategoryService
{
    public function getPaginatedList(int $perPage = 10): LengthAwarePaginator
    {
        return Category::withCount('products')
            ->orderBy('name')
            ->paginate($perPage);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createCategory(array $data): Category
    {
        return DB::transaction(fn (): Category => Category::create([
            'name' => $data['name'],
            'slug' => ! empty($data['slug']) ? $data['slug'] : Str::slug($data['name']),
            'description' => $data['description'] ?? null,
        ]));
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateCategory(Category $category, array $data): Category
    {
        return DB::transaction(function () use ($category, $data): Category {
            $category->update([
                'name' => $data['name'],
                'slug' => ! empty($data['slug']) ? $data['slug'] : Str::slug($data['name']),
                'description' => $data['description'] ?? null,
            ]);

            return $category;
        });
    }

    public function deleteCategory(Category $category): void
    {
        DB::transaction(function () use ($category): void {
            $category->delete();
        });
    }
}
