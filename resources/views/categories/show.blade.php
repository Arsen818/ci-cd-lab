@extends('layouts.app')

@section('title', 'Категорія: ' . $category->name)

@section('content')
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0">Категорія: {{ $category->name }}</h2>
            <div>
                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning btn-sm">Редагувати</a>
                <a href="{{ route('categories.index') }}" class="btn btn-secondary btn-sm">Назад</a>
            </div>
        </div>
        <div class="card-body">
            <p><strong>Slug:</strong> <code>{{ $category->slug }}</code></p>
            <p class="mb-0"><strong>Опис:</strong> {{ $category->description ?? 'Немає опису' }}</p>
        </div>
    </div>

    <h5>Товари у цій категорії ({{ $category->products->count() }}):</h5>
    <ul class="list-group shadow-sm">
        @forelse ($category->products as $product)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <a href="{{ route('catalog.show', $product->id) }}">{{ $product->name }} ({{ $product->sku }})</a>
                <span class="badge bg-secondary">{{ $product->stock_quantity }} шт.</span>
            </li>
        @empty
            <li class="list-group-item text-muted">У цій категорії ще немає товарів.</li>
        @endforelse
    </ul>
@endsection