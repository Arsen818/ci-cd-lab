<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Supplier\StoreSupplierRequest;
use App\Http\Requests\Supplier\UpdateSupplierRequest;
use App\Models\Supplier;
use App\Models\WarehouseProduct;
use App\Services\SupplierService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function __construct(
        private readonly SupplierService $supplierService
    ) {}

    public function index(): View
    {
        $suppliers = $this->supplierService->getPaginatedList();

        return view('suppliers.index', compact('suppliers'));
    }

    public function create(): View
    {
        $this->authorize('create', Supplier::class);

        $products = WarehouseProduct::orderBy('name')->get();

        return view('suppliers.create', compact('products'));
    }

    public function store(StoreSupplierRequest $request): RedirectResponse
    {
        $this->authorize('create', Supplier::class);

        $this->supplierService->createSupplier($request->validated());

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

    public function update(UpdateSupplierRequest $request, Supplier $supplier): RedirectResponse
    {
        $this->authorize('update', $supplier);

        $data = $request->validated();
        $data['products'] = $data['products'] ?? [];

        $this->supplierService->updateSupplier($supplier, $data);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Дані постачальника успішно оновлено!');
    }

    public function destroy(Supplier $supplier): RedirectResponse
    {
        $this->authorize('delete', $supplier);

        $this->supplierService->deleteSupplier($supplier);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Постачальника успішно видалено!');
    }
}
