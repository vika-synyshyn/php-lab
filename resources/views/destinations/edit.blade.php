@extends('layouts.app')

@section('title', 'Редагування напрямку')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h2>Редагування напрямку</h2>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    Виправте помилки у формі.
                </div>
            @endif

            <form action="{{ route('destinations.update', $destination->id) }}" method="POST">
                @csrf
                @method('PUT')

                @include('destinations.form')

                <button type="submit" class="btn btn-primary">
                    Оновити
                </button>

                <a href="{{ route('destinations.index') }}" class="btn btn-secondary">
                    Скасувати
                </a>
            </form>
        </div>
    </div>
@endsection
