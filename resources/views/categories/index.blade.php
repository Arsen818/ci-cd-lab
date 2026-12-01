@extends('layouts.app')

@section('title', 'Категорії товарів')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Категорії товарів (1:M)</h1>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">Додати категорію</a>
    </div>

    <div class="table-responsive bg-white shadow-sm rounded">
        <table class="table table-bordered table-striped align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Назва категорії</th>
                    <th>Slug</th>
                    <th>Кількість товарів</th>
                    <th>Опис</th>
                    <th>Дії</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td class="fw-semibold">{{ $category->name }}</td>
                        <td><code>{{ $category->slug }}</code></td>
                        <td><span class="badge bg-info text-dark">{{ $category->products_count }}</span></td>
                        <td>{{ $category->description ?? '—' }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('categories.show', $category->id) }}" class="btn btn-sm btn-info text-white">Перегляд</a>
                            <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-sm btn-warning">Редаг.</a>
                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Видалити категорію та пов’язані товари?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Видалити</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-3">Категорій не знайдено.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $categories->links('pagination::bootstrap-5') }}</div>
@endsection