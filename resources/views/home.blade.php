@extends('layouts.app')

@section('title', 'Головна сторінка — Складський облік')

@section('content')
    <div class="p-5 mb-4 bg-white rounded-3 shadow-sm border">
        <h1 class="display-5 fw-bold">Система обліку товарів на складі</h1>
        <p class="col-md-9 fs-5 text-muted">
            Лабораторна робота № 7: вебзастосунок із серверним рендерингом (SSR) на базі шаблонізатора Blade,
            компонентним підходом та повним CRUD-управлінням сутностями і зв’язками 1:M та M:M.
        </p>
        <div class="d-flex flex-wrap gap-2 mt-4">
            <a href="{{ route('catalog.index') }}" class="btn btn-primary btn-lg">Перейти до каталогу товарів</a>
            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-lg">Категорії товарів</a>
            <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary btn-lg">Постачальники</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Товари складу (Products)</h5>
                    <p class="card-text text-muted">Облік номенклатури, артикулів (SKU), цін, залишків, зон зберігання, категорій та постачальників.</p>
                    <a href="{{ route('catalog.index') }}" class="btn btn-sm btn-primary">Відкрити каталог</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Категорії (Зв’язок 1:M)</h5>
                    <p class="card-text text-muted">Групування складських позицій за товарними групами з автоматичним підрахунком позицій.</p>
                    <a href="{{ route('categories.index') }}" class="btn btn-sm btn-primary">Керувати категоріями</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Постачальники (Зв’язок M:M)</h5>
                    <p class="card-text text-muted">Ведення бази контрагентів та прив’язка постачальників до складських товарів.</p>
                    <a href="{{ route('suppliers.index') }}" class="btn btn-sm btn-primary">Керувати постачальниками</a>
                </div>
            </div>
        </div>
    </div>
@endsection