<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\WarehouseProduct;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

class ProductApiController extends Controller
{
    #[OA\Get(
        path: '/products',
        summary: 'Отримати список товарів складу із пагінацією',
        tags: ['Products'],
        responses: [
            new OA\Response(response: 200, description: 'Успішне отримання списку товарів'),
        ]
    )]
    public function index(): AnonymousResourceCollection
    {
        $products = WarehouseProduct::with(['category', 'suppliers'])->paginate(10);

        return ProductResource::collection($products);
    }

    #[OA\Post(
        path: '/products',
        summary: 'Створити новий товар на складі',
        security: [['bearerAuth' => []]],
        tags: ['Products'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'sku', 'price', 'category_id'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Котел газовий Bosch Condens'),
                    new OA\Property(property: 'sku', type: 'string', example: 'SKU-2026-01'),
                    new OA\Property(property: 'price', type: 'number', format: 'float', example: 32500.00),
                    new OA\Property(property: 'stock_quantity', type: 'integer', example: 10),
                    new OA\Property(property: 'location_zone', type: 'string', example: 'Zone-A1'),
                    new OA\Property(property: 'category_id', type: 'integer', example: 1),
                    new OA\Property(property: 'suppliers', type: 'array', items: new OA\Items(type: 'integer'), example: [1, 2]),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Товар успішно створено'),
            new OA\Response(response: 401, description: 'Неавторизований доступ (відсутній Bearer-токен)'),
            new OA\Response(response: 422, description: 'Помилка валідації вхідних даних'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', WarehouseProduct::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'sku' => ['required', 'string', 'max:50', 'unique:products,sku'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'location_zone' => ['nullable', 'string', 'max:50'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'suppliers' => ['nullable', 'array'],
            'suppliers.*' => ['integer', 'exists:suppliers,id'],
        ]);

        $product = WarehouseProduct::create([
            'user_id' => $request->user()->id,
            'name' => $validated['name'],
            'sku' => $validated['sku'],
            'price' => $validated['price'],
            'stock_quantity' => $validated['stock_quantity'] ?? 0,
            'location_zone' => $validated['location_zone'] ?? 'Zone-A1',
            'category_id' => $validated['category_id'],
            'is_active' => true,
        ]);

        if (! empty($validated['suppliers'])) {
            $product->suppliers()->sync($validated['suppliers']);
        }

        $product->load(['category', 'suppliers']);

        return (new ProductResource($product))
            ->response()
            ->setStatusCode(201);
    }

    #[OA\Get(
        path: '/products/{product}',
        summary: 'Отримати детальну інформацію про товар',
        tags: ['Products'],
        parameters: [
            new OA\Parameter(name: 'product', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Дані товару'),
            new OA\Response(response: 404, description: 'Товар не знайдено'),
        ]
    )]
    public function show(WarehouseProduct $product): ProductResource
    {
        $product->load(['category', 'suppliers']);

        return new ProductResource($product);
    }

    #[OA\Put(
        path: '/products/{product}',
        summary: 'Оновити товар (дозволено лише власнику запису)',
        security: [['bearerAuth' => []]],
        tags: ['Products'],
        parameters: [
            new OA\Parameter(name: 'product', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'sku', 'price', 'category_id'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Котел газовий Bosch Updated'),
                    new OA\Property(property: 'sku', type: 'string', example: 'SKU-2026-01'),
                    new OA\Property(property: 'price', type: 'number', format: 'float', example: 33900.00),
                    new OA\Property(property: 'stock_quantity', type: 'integer', example: 8),
                    new OA\Property(property: 'location_zone', type: 'string', example: 'Zone-B2'),
                    new OA\Property(property: 'category_id', type: 'integer', example: 1),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Товар успішно оновлено'),
            new OA\Response(response: 401, description: 'Неавторизований доступ'),
            new OA\Response(response: 403, description: 'Заборонено (спроба оновити чужий запис)'),
        ]
    )]
    public function update(Request $request, WarehouseProduct $product): ProductResource
    {
        $this->authorize('update', $product);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'sku' => ['required', 'string', 'max:50', Rule::unique('products', 'sku')->ignore($product->id)],
            'price' => ['required', 'numeric', 'min:0'],
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'location_zone' => ['nullable', 'string', 'max:50'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'suppliers' => ['nullable', 'array'],
            'suppliers.*' => ['integer', 'exists:suppliers,id'],
        ]);

        $product->update($validated);

        if (array_key_exists('suppliers', $validated)) {
            $product->suppliers()->sync($validated['suppliers'] ?? []);
        }

        $product->load(['category', 'suppliers']);

        return new ProductResource($product);
    }

    #[OA\Delete(
        path: '/products/{product}',
        summary: 'Видалити товар (дозволено лише власнику запису)',
        security: [['bearerAuth' => []]],
        tags: ['Products'],
        parameters: [
            new OA\Parameter(name: 'product', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Товар успішно видалено'),
            new OA\Response(response: 401, description: 'Неавторизований доступ'),
            new OA\Response(response: 403, description: 'Заборонено (спроба видалити чужий запис)'),
        ]
    )]
    public function destroy(WarehouseProduct $product): JsonResponse
    {
        $this->authorize('delete', $product);

        $product->delete();

        return response()->json(['message' => 'Товар успішно видалено.']);
    }
}
