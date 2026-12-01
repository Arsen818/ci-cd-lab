@extends('layouts.app')

@section('title', 'Редагувати товар')

@section('content')
    <div class="card shadow-sm mx-auto" style="max-width: 720px;">
        <div class="card-header bg-white">
            <h2 class="h4 mb-0">Редагування товару #{{ $catalog->id }}</h2>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">Виправте помилки у формі нижче.</div>
            @endif

            <form action="{{ route('catalog.update', $catalog->id) }}" method="POST">
                @csrf
                @method('PUT')

                <x-form.input name="name" label="Назва товару" :value="$catalog->name" required />
                <x-form.input name="sku" label="Артикул / Код (SKU)" :value="$catalog->sku" required />

                <div class="row">
                    <div class="col-md-4">
                        <x-form.input name="price" label="Ціна (грн)" type="number" step="0.01" :value="$catalog->price" />
                    </div>
                    <div class="col-md-4">
                        <x-form.input name="stock_quantity" label="Кількість на складі" type="number" :value="$catalog->stock_quantity" />
                    </div>
                    <div class="col-md-4">
                        <x-form.input name="location_zone" label="Зона зберігання" :value="$catalog->location_zone" />
                    </div>
                </div>

                <div class="mb-3">
                    <label for="category_id" class="form-label">Категорія (зв’язок 1:M)</label>
                    <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror">
                        <option value="">-- Оберіть категорію --</option>
                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ old('category_id', $catalog->category_id) == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label d-block">Постачальники (зв’язок M:M)</label>
                    @foreach ($suppliers as $supplier)
                        <div class="form-check form-check-inline">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="suppliers[]"
                                id="supplier_{{ $supplier->id }}"
                                value="{{ $supplier->id }}"
                                {{ in_array($supplier->id, old('suppliers', $catalog->suppliers->pluck('id')->toArray())) ? 'checked' : '' }}
                            >
                            <label class="form-check-label" for="supplier_{{ $supplier->id }}">{{ $supplier->name }}</label>
                        </div>
                    @endforeach
                    @error('suppliers')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $catalog->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Активна позиція на складі</label>
                </div>

                <button type="submit" class="btn btn-primary mt-2">Оновити</button>
                <a href="{{ route('catalog.index') }}" class="btn btn-secondary mt-2">Скасувати</a>
            </form>
        </div>
    </div>
@endsection