@extends('layouts.app')

@section('title', 'Створення бронювання')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h2>Створення бронювання</h2>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    Виправте помилки у формі.
                </div>
            @endif

            <form action="{{ route('bookings.store') }}" method="POST">
                @csrf


                @include('bookings.form')

                <button type="submit" class="btn btn-primary">
                    Зберегти
                </button>

                <a href="{{ route('bookings.index') }}" class="btn btn-secondary">
                    Скасувати
                </a>
            </form>
        </div>
    </div>
@endsection
