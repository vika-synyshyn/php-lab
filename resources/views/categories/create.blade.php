@extends('layouts.app')

@section('title', 'Створення категорії')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h2>Створення категорії</h2>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    Виправте помилки у формі.
                </div>
            @endif

            <form action="{{ route('categories.store') }}" method="POST">
                @csrf


                @include('categories.form')

                <button type="submit" class="btn btn-primary">
                    Зберегти
                </button>

                <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                    Скасувати
                </a>
            </form>
        </div>
    </div>
@endsection
