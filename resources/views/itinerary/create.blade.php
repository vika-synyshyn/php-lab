@extends('layouts.app')

@section('title', 'Створення дня подорожі')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h2>Створення дня подорожі</h2>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    Виправте помилки у формі.
                </div>
            @endif

            <form action="{{ route('itinerary.store') }}" method="POST">
                @csrf


                @include('itinerary.form')

                <button type="submit" class="btn btn-primary">
                    Зберегти
                </button>

                <a href="{{ route('itinerary.index') }}" class="btn btn-secondary">
                    Скасувати
                </a>
            </form>
        </div>
    </div>
@endsection
