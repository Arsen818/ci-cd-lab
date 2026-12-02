<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

class CategoryApiController extends Controller
{
    public function __construct(
        private readonly CategoryService $categoryService
    ) {}

    #[OA\Get(path: '/categories', summary: 'Список категорій', tags: ['Categories'], responses: [new OA\Response(response: 200, description: 'OK')])]
    public function index(): AnonymousResourceCollection
    {
        return CategoryResource::collection($this->categoryService->getPaginatedList());
    }

    #[OA\Post(path: '/categories', summary: 'Створити категорію', security: [['bearerAuth' => []]], tags: ['Categories'], responses: [new OA\Response(response: 201, description: 'Created')])]
    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $this->authorize('create', Category::class);
        $category = $this->categoryService->createCategory($request->validated());

        return (new CategoryResource($category))->response()->setStatusCode(201);
    }

    #[OA\Get(path: '/categories/{category}', summary: 'Переглянути категорію', tags: ['Categories'], parameters: [new OA\Parameter(name: 'category', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'OK')])]
    public function show(Category $category): CategoryResource
    {
        return new CategoryResource($category);
    }

    #[OA\Put(path: '/categories/{category}', summary: 'Оновити категорію', security: [['bearerAuth' => []]], tags: ['Categories'], parameters: [new OA\Parameter(name: 'category', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'OK')])]
    public function update(UpdateCategoryRequest $request, Category $category): CategoryResource
    {
        $this->authorize('update', $category);

        return new CategoryResource($this->categoryService->updateCategory($category, $request->validated()));
    }

    #[OA\Delete(path: '/categories/{category}', summary: 'Видалити категорію', security: [['bearerAuth' => []]], tags: ['Categories'], parameters: [new OA\Parameter(name: 'category', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 204, description: 'No Content')])]
    public function destroy(Category $category): JsonResponse
    {
        $this->authorize('delete', $category);
        $this->categoryService->deleteCategory($category);

        return response()->json(null, 204);
    }
}
