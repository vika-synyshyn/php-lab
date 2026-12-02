@extends('layouts.app')

@section('title', 'Створення рішення модерації')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h2>Створення рішення модерації</h2>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    Виправте помилки у формі.
                </div>
            @endif

            <form action="{{ route('tours.moderation.store', $tour->id) }}" method="POST">
                @csrf


                @include('moderation.form')

                <button type="submit" class="btn btn-primary">
                    Зберегти
                </button>

                <a href="{{ route('tours.moderation.index', $tour->id) }}" class="btn btn-secondary">
                    Скасувати
                </a>
            </form>
        </div>
    </div>
@endsection
