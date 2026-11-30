<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Models\WarehouseProduct;
use App\Services\WarehouseProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class StockItemController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $products = WarehouseProduct::query()
            ->with(['category:id,name,slug', 'suppliers:id,name'])
            ->where('is_active', true)
            ->paginate(15);

        return response()->json([
            'status' => 'success',
            'data' => $products,
        ], 200);
    }

    public function store(StoreProductRequest $request, WarehouseProductService $productService): JsonResponse
    {
        Gate::authorize('create', WarehouseProduct::class);

        $product = $productService->createProduct($request->validated());

        return response()->json([
            'status' => 'created',
            'data' => $product,
        ], 201);
    }

    public function show(WarehouseProduct $product): JsonResponse
    {
        $product->load(['category', 'suppliers']);

        return response()->json([
            'status' => 'success',
            'data' => $product,
        ], 200);
    }

    public function destroy(WarehouseProduct $product): Response
    {
        Gate::authorize('delete', $product);

        $product->delete();

        return response()->noContent();
    }

    public function health(): JsonResponse
    {
        return response()->json(['status' => 'OK'], 200);
    }
}
