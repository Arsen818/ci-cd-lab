<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\WarehouseProduct;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function index(): View
    {
        $suppliers = Supplier::withCount('products')->orderBy('name')->paginate(10);

        return view('suppliers.index', compact('suppliers'));
    }

    public function create(): View
    {
        $this->authorize('create', Supplier::class);

        $products = WarehouseProduct::orderBy('name')->get();

        return view('suppliers.create', compact('products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Supplier::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255', 'unique:suppliers,name'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'products' => ['nullable', 'array'],
            'products.*' => ['integer', 'exists:products,id'],
        ]);

        $supplier = Supplier::create([
            'name' => $validated['name'],
            'contact_email' => $validated['contact_email'] ?? null,
            'phone' => $validated['phone'] ?? null,
        ]);

        if (! empty($validated['products'])) {
            $supplier->products()->sync($validated['products']);
        }

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Постачальника успішно створено!');
    }

    public function show(Supplier $supplier): View
    {
        $supplier->load('products');

        return view('suppliers.show', compact('supplier'));
    }

    public function edit(Supplier $supplier): View
    {
        $this->authorize('update', $supplier);

        $products = WarehouseProduct::orderBy('name')->get();
        $supplier->load('products');

        return view('suppliers.edit', compact('supplier', 'products'));
    }

    public function update(Request $request, Supplier $supplier): RedirectResponse
    {
        $this->authorize('update', $supplier);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255', Rule::unique('suppliers', 'name')->ignore($supplier->id)],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'products' => ['nullable', 'array'],
            'products.*' => ['integer', 'exists:products,id'],
        ]);

        $supplier->update([
            'name' => $validated['name'],
            'contact_email' => $validated['contact_email'] ?? null,
            'phone' => $validated['phone'] ?? null,
        ]);

        $supplier->products()->sync($validated['products'] ?? []);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Дані постачальника успішно оновлено!');
    }

    public function destroy(Supplier $supplier): RedirectResponse
    {
        $this->authorize('delete', $supplier);

        $supplier->delete();

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Постачальника успішно видалено!');
    }
}
