<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Supplier;
use App\Models\WarehouseProduct;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $items = WarehouseProduct::with(['category', 'suppliers'])
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('catalog.index', compact('items'));
    }

    public function create(): View
    {
        $this->authorize('create', WarehouseProduct::class);

        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('catalog.create', compact('categories', 'suppliers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', WarehouseProduct::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'sku' => ['required', 'string', 'max:50', 'unique:products,sku'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'location_zone' => ['required', 'string', 'max:50'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'suppliers' => ['nullable', 'array'],
            'suppliers.*' => ['integer', 'exists:suppliers,id'],
        ]);

        $product = WarehouseProduct::create([
            'user_id' => auth()->id(),
            'name' => $validated['name'],
            'sku' => $validated['sku'],
            'price' => $validated['price'],
            'stock_quantity' => $validated['stock_quantity'],
            'location_zone' => $validated['location_zone'],
            'category_id' => $validated['category_id'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        if (! empty($validated['suppliers'])) {
            $product->suppliers()->sync($validated['suppliers']);
        }

        return redirect()
            ->route('catalog.index')
            ->with('success', 'Товар успішно створено!');
    }

    public function show(WarehouseProduct $catalog): View
    {
        $catalog->load(['category', 'suppliers']);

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

    public function update(Request $request, WarehouseProduct $catalog): RedirectResponse
    {
        $this->authorize('update', $catalog);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'sku' => ['required', 'string', 'max:50', Rule::unique('products', 'sku')->ignore($catalog->id)],
            'price' => ['required', 'numeric', 'min:0'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'location_zone' => ['required', 'string', 'max:50'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'suppliers' => ['nullable', 'array'],
            'suppliers.*' => ['integer', 'exists:suppliers,id'],
        ]);

        $catalog->update([
            'name' => $validated['name'],
            'sku' => $validated['sku'],
            'price' => $validated['price'],
            'stock_quantity' => $validated['stock_quantity'],
            'location_zone' => $validated['location_zone'],
            'category_id' => $validated['category_id'],
            'is_active' => $request->boolean('is_active'),
        ]);

        $catalog->suppliers()->sync($validated['suppliers'] ?? []);

        return redirect()
            ->route('catalog.index')
            ->with('success', 'Товар успішно оновлено!');
    }

    public function destroy(WarehouseProduct $catalog): RedirectResponse
    {
        $this->authorize('delete', $catalog);

        $catalog->delete();

        return redirect()
            ->route('catalog.index')
            ->with('success', 'Товар успішно видалено!');
    }
}
