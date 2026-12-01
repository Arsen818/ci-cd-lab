@extends('layouts.app')

@section('title', 'Каталог товарів складу')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Каталог товарів складу</h1>
        @auth
            <a href="{{ route('catalog.create') }}" class="btn btn-primary">Додати новий запис</a>
        @endauth
    </div>

    <div class="table-responsive bg-white shadow-sm rounded">
        <table class="table table-bordered table-striped align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Артикул (SKU)</th>
                    <th>Назва</th>
                    <th>Категорія (1:M)</th>
                    <th>Постачальники (M:M)</th>
                    <th>Ціна, грн</th>
                    <th>Залишок</th>
                    <th>Зона</th>
                    <th>Дії</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td class="text-nowrap"><code>{{ $item->sku }}</code></td>
                        <td class="fw-semibold">{{ $item->name }}</td>
                        <td>{{ $item->category->name ?? 'Немає' }}</td>
                        <td>
                            @forelse ($item->suppliers as $supplier)
                                <span class="badge bg-secondary">{{ $supplier->name }}</span>
                            @empty
                                <span class="text-muted small">—</span>
                            @endforelse
                        </td>
                        <td class="text-nowrap">{{ number_format((float) $item->price, 2, '.', ' ') }}</td>
                        <td class="text-nowrap">{{ $item->stock_quantity }} шт.</td>
                        <td class="text-nowrap">{{ $item->location_zone }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('catalog.show', $item->id) }}" class="btn btn-sm btn-info text-white">Перегляд</a>

                            @can('update', $item)
                                <a href="{{ route('catalog.edit', $item->id) }}" class="btn btn-sm btn-warning">Редаг.</a>
                            @endcan

                            @can('delete', $item)
                                <form action="{{ route('catalog.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Дійсно видалити цей товар?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Видалити</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-4">Записів не знайдено.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Пагінація -->
    <div class="mt-3">
        {{ $items->links('pagination::bootstrap-5') }}
    </div>
@endsection