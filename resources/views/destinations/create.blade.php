@extends('layouts.app')

@section('title', 'Створення напрямку')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h2>Створення напрямку</h2>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    Виправте помилки у формі.
                </div>
            @endif

            <form action="{{ route('destinations.store') }}" method="POST">
                @csrf


                @include('destinations.form')

                <button type="submit" class="btn btn-primary">
                    Зберегти
                </button>

                <a href="{{ route('destinations.index') }}" class="btn btn-secondary">
                    Скасувати
                </a>
            </form>
        </div>
    </div>
@endsection
