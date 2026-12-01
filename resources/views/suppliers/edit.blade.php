@extends('layouts.app')

@section('title', 'Редагувати постачальника')

@section('content')
    <div class="card shadow-sm mx-auto" style="max-width: 650px;">
        <div class="card-header bg-white"><h2 class="h4 mb-0">Редагування постачальника #{{ $supplier->id }}</h2></div>
        <div class="card-body">
            <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
                @csrf
                @method('PUT')
                <x-form.input name="name" label="Назва компанії" :value="$supplier->name" required />
                <x-form.input name="contact_email" label="Контактний Email" type="email" :value="$supplier->contact_email" />
                <x-form.input name="phone" label="Телефон" :value="$supplier->phone" />

                <div class="mb-3">
                    <label class="form-label d-block">Товари постачальника (зв’язок M:M)</label>
                    @foreach ($products as $product)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="products[]" id="prod_{{ $product->id }}" value="{{ $product->id }}"
                                {{ in_array($product->id, old('products', $supplier->products->pluck('id')->toArray())) ? 'checked' : '' }}>
                            <label class="form-check-label" for="prod_{{ $product->id }}">{{ $product->name }} ({{ $product->sku }})</label>
                        </div>
                    @endforeach
                </div>

                <button type="submit" class="btn btn-primary">Оновити</button>
                <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Скасувати</a>
            </form>
        </div>
    </div>
@endsection