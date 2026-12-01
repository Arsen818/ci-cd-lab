@extends('layouts.app')

@section('title', 'Нова категорія')

@section('content')
    <div class="card shadow-sm mx-auto" style="max-width: 600px;">
        <div class="card-header bg-white"><h2 class="h4 mb-0">Створення категорії</h2></div>
        <div class="card-body">
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <x-form.input name="name" label="Назва категорії" required />
                <x-form.input name="slug" label="URL-ідентифікатор (slug, необов’язково)" />
                <x-form.input name="description" label="Опис категорії" />
                <button type="submit" class="btn btn-success">Зберегти</button>
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">Скасувати</a>
            </form>
        </div>
    </div>
@endsection