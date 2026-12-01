@extends('layouts.app')

@section('title', 'Картка товару: ' . $item->name)

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0">Детальна інформація про товар #{{ $item->id }}</h2>
            <div>
                <a href="{{ route('catalog.edit', $item->id) }}" class="btn btn-warning btn-sm">Редагувати</a>
                <a href="{{ route('catalog.index') }}" class="btn btn-secondary btn-sm">Назад до списку</a>
            </div>
        </div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Назва товару:</dt>
                <dd class="col-sm-9 fw-bold">{{ $item->name }}</dd>

                <dt class="col-sm-3">Артикул (SKU):</dt>
                <dd class="col-sm-9"><code>{{ $item->sku }}</code></dd>

                <dt class="col-sm-3">Категорія (1:M):</dt>
                <dd class="col-sm-9">{{ $item->category->name ?? 'Не вказано' }}</dd>

                <dt class="col-sm-3">Ціна за одиницю:</dt>
                <dd class="col-sm-9">{{ number_format((float) $item->price, 2, '.', ' ') }} грн</dd>

                <dt class="col-sm-3">Залишок на складі:</dt>
                <dd class="col-sm-9">{{ $item->stock_quantity }} шт.</dd>

                <dt class="col-sm-3">Зона зберігання:</dt>
                <dd class="col-sm-9">{{ $item->location_zone }}</dd>

                <dt class="col-sm-3">Статус активності:</dt>
                <dd class="col-sm-9">
                    @if ($item->is_active)
                        <span class="badge bg-success">Активний</span>
                    @else
                        <span class="badge bg-danger">Неактивний</span>
                    @endif
                </dd>

                <dt class="col-sm-3">Постачальники (M:M):</dt>
                <dd class="col-sm-9">
                    @forelse ($item->suppliers as $supplier)
                        <span class="badge bg-primary me-1">{{ $supplier->name }}</span>
                    @empty
                        <span class="text-muted">Постачальників не прив’язано</span>
                    @endforelse
                </dd>
            </dl>
        </div>
    </div>
@endsection