<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SupplierResource;
use App\Models\Supplier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

class SupplierApiController extends Controller
{
    #[OA\Get(
        path: '/suppliers',
        summary: 'Отримати список постачальників',
        tags: ['Suppliers'],
        responses: [new OA\Response(response: 200, description: 'Список постачальників')]
    )]
    public function index(): AnonymousResourceCollection
    {
        return SupplierResource::collection(Supplier::withCount('products')->paginate(10));
    }

    #[OA\Post(
        path: '/suppliers',
        summary: 'Додати постачальника',
        security: [['bearerAuth' => []]],
        tags: ['Suppliers'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'ТОВ Акватерм Україна'),
                    new OA\Property(property: 'contact_email', type: 'string', example: 'sales@aquatherm.ua'),
                    new OA\Property(property: 'phone', type: 'string', example: '+380671234567'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Постачальника створено'),
            new OA\Response(response: 401, description: 'Неавторизований доступ'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Supplier::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255', 'unique:suppliers,name'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $supplier = Supplier::create($validated);

        return (new SupplierResource($supplier))->response()->setStatusCode(201);
    }

    #[OA\Get(
        path: '/suppliers/{supplier}',
        summary: 'Переглянути постачальника',
        tags: ['Suppliers'],
        parameters: [new OA\Parameter(name: 'supplier', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'Дані постачальника')]
    )]
    public function show(Supplier $supplier): SupplierResource
    {
        return new SupplierResource($supplier);
    }

    #[OA\Put(
        path: '/suppliers/{supplier}',
        summary: 'Оновити постачальника',
        security: [['bearerAuth' => []]],
        tags: ['Suppliers'],
        parameters: [new OA\Parameter(name: 'supplier', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'Постачальника оновлено')]
    )]
    public function update(Request $request, Supplier $supplier): SupplierResource
    {
        $this->authorize('update', $supplier);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255', Rule::unique('suppliers', 'name')->ignore($supplier->id)],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $supplier->update($validated);

        return new SupplierResource($supplier);
    }

    #[OA\Delete(
        path: '/suppliers/{supplier}',
        summary: 'Видалити постачальника',
        security: [['bearerAuth' => []]],
        tags: ['Suppliers'],
        parameters: [new OA\Parameter(name: 'supplier', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'Постачальника видалено')]
    )]
    public function destroy(Supplier $supplier): JsonResponse
    {
        $this->authorize('delete', $supplier);

        $supplier->delete();

        return response()->json(['message' => 'Постачальника успішно видалено.']);
    }
}
