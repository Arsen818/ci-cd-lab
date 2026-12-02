<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Supplier\StoreSupplierRequest;
use App\Http\Requests\Supplier\UpdateSupplierRequest;
use App\Http\Resources\SupplierResource;
use App\Models\Supplier;
use App\Services\SupplierService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

class SupplierApiController extends Controller
{
    public function __construct(
        private readonly SupplierService $supplierService
    ) {}

    #[OA\Get(path: '/suppliers', summary: 'Список постачальників', tags: ['Suppliers'], responses: [new OA\Response(response: 200, description: 'OK')])]
    public function index(): AnonymousResourceCollection
    {
        return SupplierResource::collection($this->supplierService->getPaginatedList());
    }

    #[OA\Post(path: '/suppliers', summary: 'Створити постачальника', security: [['bearerAuth' => []]], tags: ['Suppliers'], responses: [new OA\Response(response: 201, description: 'Created')])]
    public function store(StoreSupplierRequest $request): JsonResponse
    {
        $this->authorize('create', Supplier::class);
        $supplier = $this->supplierService->createSupplier($request->validated());

        return (new SupplierResource($supplier))->response()->setStatusCode(201);
    }

    #[OA\Get(path: '/suppliers/{supplier}', summary: 'Переглянути постачальника', tags: ['Suppliers'], parameters: [new OA\Parameter(name: 'supplier', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'OK')])]
    public function show(Supplier $supplier): SupplierResource
    {
        return new SupplierResource($supplier);
    }

    #[OA\Put(path: '/suppliers/{supplier}', summary: 'Оновити постачальника', security: [['bearerAuth' => []]], tags: ['Suppliers'], parameters: [new OA\Parameter(name: 'supplier', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'OK')])]
    public function update(UpdateSupplierRequest $request, Supplier $supplier): SupplierResource
    {
        $this->authorize('update', $supplier);

        return new SupplierResource($this->supplierService->updateSupplier($supplier, $request->validated()));
    }

    #[OA\Delete(path: '/suppliers/{supplier}', summary: 'Видалити постачальника', security: [['bearerAuth' => []]], tags: ['Suppliers'], parameters: [new OA\Parameter(name: 'supplier', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 204, description: 'No Content')])]
    public function destroy(Supplier $supplier): JsonResponse
    {
        $this->authorize('delete', $supplier);
        $this->supplierService->deleteSupplier($supplier);

        return response()->json(null, 204);
    }
}
