@extends('layouts.app')

@section('title', 'Редагування дня подорожі')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h2>Редагування дня подорожі</h2>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    Виправте помилки у формі.
                </div>
            @endif

            <form action="{{ route('itinerary.update', $day->id) }}" method="POST">
                @csrf
                @method('PUT')

                @include('itinerary.form')

                <button type="submit" class="btn btn-primary">
                    Оновити
                </button>

                <a href="{{ route('itinerary.index') }}" class="btn btn-secondary">
                    Скасувати
                </a>
            </form>
        </div>
    </div>
@endsection
