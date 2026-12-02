<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\WarehouseProduct;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

class ProductApiController extends Controller
{
    public function __construct(
        private readonly ProductService $productService
    ) {}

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
        $products = $this->productService->getPaginatedList();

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
                required: ['name', 'price', 'category_id'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Котел газовий Bosch Condens'),
                    new OA\Property(property: 'sku', type: 'string', example: 'SKU-2026-09'),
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
            new OA\Response(response: 401, description: 'Неавторизований доступ'),
            new OA\Response(response: 422, description: 'Помилка валідації'),
        ]
    )]
    public function store(StoreProductRequest $request): JsonResponse
    {
        $this->authorize('create', WarehouseProduct::class);

        $product = $this->productService->createProduct(
            $request->validated(),
            $request->user()
        );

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
        return new ProductResource($product->load(['category', 'suppliers', 'owner']));
    }

    #[OA\Put(
        path: '/products/{product}',
        summary: 'Оновити товар (лише власник запису)',
        security: [['bearerAuth' => []]],
        tags: ['Products'],
        parameters: [
            new OA\Parameter(name: 'product', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Товар успішно оновлено'),
            new OA\Response(response: 403, description: 'Заборонено'),
        ]
    )]
    public function update(UpdateProductRequest $request, WarehouseProduct $product): ProductResource
    {
        $this->authorize('update', $product);

        $updatedProduct = $this->productService->updateProduct($product, $request->validated());

        return new ProductResource($updatedProduct);
    }

    #[OA\Delete(
        path: '/products/{product}',
        summary: 'Видалити товар (лише власник запису)',
        security: [['bearerAuth' => []]],
        tags: ['Products'],
        parameters: [
            new OA\Parameter(name: 'product', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Товар успішно видалено'),
            new OA\Response(response: 403, description: 'Заборонено'),
        ]
    )]
    public function destroy(WarehouseProduct $product): JsonResponse
    {
        $this->authorize('delete', $product);

        $this->productService->deleteProduct($product);

        return response()->json(null, 204);
    }
}
