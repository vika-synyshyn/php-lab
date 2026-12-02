@extends('layouts.app')

@section('title', 'Редагування рішення модерації')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h2>Редагування рішення модерації</h2>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    Виправте помилки у формі.
                </div>
            @endif

            <form action="{{ route('tours.moderation.update', [$tour->id, $record->id]) }}" method="POST">
                @csrf
                @method('PUT')

                @include('moderation.form')

                <button type="submit" class="btn btn-primary">
                    Оновити
                </button>

                <a href="{{ route('tours.moderation.index', $tour->id) }}" class="btn btn-secondary">
                    Скасувати
                </a>
            </form>
        </div>
    </div>
@endsection
