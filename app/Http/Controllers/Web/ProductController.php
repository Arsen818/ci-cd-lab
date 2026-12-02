<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\WarehouseProduct;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService
    ) {}

    public function index(): View
    {
        $items = $this->productService->getPaginatedList();

        return view('catalog.index', compact('items'));
    }

    public function create(): View
    {
        $this->authorize('create', WarehouseProduct::class);

        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('catalog.create', compact('categories', 'suppliers'));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $this->authorize('create', WarehouseProduct::class);

        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $this->productService->createProduct($data, $request->user());

        return redirect()
            ->route('catalog.index')
            ->with('success', 'Товар успішно створено!');
    }

    public function show(WarehouseProduct $catalog): View
    {
        $catalog->load(['category', 'suppliers', 'owner']);

        return view('catalog.show', ['item' => $catalog]);
    }

    public function edit(WarehouseProduct $catalog): View
    {
        $this->authorize('update', $catalog);

        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();
        $catalog->load('suppliers');

        return view('catalog.edit', compact('catalog', 'categories', 'suppliers'));
    }

    public function update(UpdateProductRequest $request, WarehouseProduct $catalog): RedirectResponse
    {
        $this->authorize('update', $catalog);

        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['suppliers'] = $data['suppliers'] ?? [];

        $this->productService->updateProduct($catalog, $data);

        return redirect()
            ->route('catalog.index')
            ->with('success', 'Товар успішно оновлено!');
    }

    public function destroy(WarehouseProduct $catalog): RedirectResponse
    {
        $this->authorize('delete', $catalog);

        $this->productService->deleteProduct($catalog);

        return redirect()
            ->route('catalog.index')
            ->with('success', 'Товар успішно видалено!');
    }
}
