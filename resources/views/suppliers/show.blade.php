@extends('layouts.app')

@section('title', 'Постачальник: ' . $supplier->name)

@section('content')
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0">Постачальник: {{ $supplier->name }}</h2>
            <div>
                <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-warning btn-sm">Редагувати</a>
                <a href="{{ route('suppliers.index') }}" class="btn btn-secondary btn-sm">Назад</a>
            </div>
        </div>
        <div class="card-body">
            <p><strong>Email:</strong> {{ $supplier->contact_email ?? 'Не вказано' }}</p>
            <p class="mb-0"><strong>Телефон:</strong> {{ $supplier->phone ?? 'Не вказано' }}</p>
        </div>
    </div>

    <h5>Товари цього постачальника ({{ $supplier->products->count() }}):</h5>
    <ul class="list-group shadow-sm">
        @forelse ($supplier->products as $product)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <a href="{{ route('catalog.show', $product->id) }}">{{ $product->name }} ({{ $product->sku }})</a>
                <span>{{ number_format((float) $product->price, 2, '.', ' ') }} грн</span>
            </li>
        @empty
            <li class="list-group-item text-muted">За постачальником ще не закріплено товарів.</li>
        @endforelse
    </ul>
@endsection