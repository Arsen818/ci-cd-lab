<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

class CategoryApiController extends Controller
{
    #[OA\Get(
        path: '/categories',
        summary: 'Отримати список категорій',
        tags: ['Categories'],
        responses: [new OA\Response(response: 200, description: 'Список категорій')]
    )]
    public function index(): AnonymousResourceCollection
    {
        return CategoryResource::collection(Category::withCount('products')->paginate(10));
    }

    #[OA\Post(
        path: '/categories',
        summary: 'Створити нову категорію',
        security: [['bearerAuth' => []]],
        tags: ['Categories'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Опалювальне обладнання'),
                    new OA\Property(property: 'description', type: 'string', example: 'Котли, радіатори, бойлери'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Категорію створено'),
            new OA\Response(response: 401, description: 'Неавторизований доступ'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Category::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $category = Category::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        return (new CategoryResource($category))->response()->setStatusCode(201);
    }

    #[OA\Get(
        path: '/categories/{category}',
        summary: 'Переглянути категорію',
        tags: ['Categories'],
        parameters: [new OA\Parameter(name: 'category', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'Дані категорії')]
    )]
    public function show(Category $category): CategoryResource
    {
        return new CategoryResource($category);
    }

    #[OA\Put(
        path: '/categories/{category}',
        summary: 'Оновити категорію',
        security: [['bearerAuth' => []]],
        tags: ['Categories'],
        parameters: [new OA\Parameter(name: 'category', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'Категорію оновлено')]
    )]
    public function update(Request $request, Category $category): CategoryResource
    {
        $this->authorize('update', $category);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255', Rule::unique('categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        return new CategoryResource($category);
    }

    #[OA\Delete(
        path: '/categories/{category}',
        summary: 'Видалити категорію',
        security: [['bearerAuth' => []]],
        tags: ['Categories'],
        parameters: [new OA\Parameter(name: 'category', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'Категорію видалено')]
    )]
    public function destroy(Category $category): JsonResponse
    {
        $this->authorize('delete', $category);

        $category->delete();

        return response()->json(['message' => 'Категорію успішно видалено.']);
    }
}
