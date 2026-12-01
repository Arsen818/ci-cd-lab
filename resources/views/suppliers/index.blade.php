@extends('layouts.app')

@section('title', 'Постачальники')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Постачальники складу (M:M)</h1>
        <a href="{{ route('suppliers.create') }}" class="btn btn-primary">Додати постачальника</a>
    </div>

    <div class="table-responsive bg-white shadow-sm rounded">
        <table class="table table-bordered table-striped align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Назва компанії</th>
                    <th>Email</th>
                    <th>Телефон</th>
                    <th>Позицій у каталозі</th>
                    <th>Дії</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($suppliers as $supplier)
                    <tr>
                        <td>{{ $supplier->id }}</td>
                        <td class="fw-semibold">{{ $supplier->name }}</td>
                        <td>{{ $supplier->contact_email ?? '—' }}</td>
                        <td>{{ $supplier->phone ?? '—' }}</td>
                        <td><span class="badge bg-secondary">{{ $supplier->products_count }}</span></td>
                        <td class="text-nowrap">
                            <a href="{{ route('suppliers.show', $supplier->id) }}" class="btn btn-sm btn-info text-white">Перегляд</a>
                            <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-sm btn-warning">Редаг.</a>
                            <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Видалити постачальника?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Видалити</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-3">Постачальників не знайдено.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $suppliers->links('pagination::bootstrap-5') }}</div>
@endsection