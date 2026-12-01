@extends('layouts.app')

@section('title', 'Редагувати категорію')

@section('content')
    <div class="card shadow-sm mx-auto" style="max-width: 600px;">
        <div class="card-header bg-white"><h2 class="h4 mb-0">Редагування категорії #{{ $category->id }}</h2></div>
        <div class="card-body">
            <form action="{{ route('categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')
                <x-form.input name="name" label="Назва категорії" :value="$category->name" required />
                <x-form.input name="slug" label="URL-ідентифікатор (slug)" :value="$category->slug" />
                <x-form.input name="description" label="Опис категорії" :value="$category->description" />
                <button type="submit" class="btn btn-primary">Оновити</button>
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">Скасувати</a>
            </form>
        </div>
    </div>
@endsection