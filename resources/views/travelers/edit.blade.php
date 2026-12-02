@extends('layouts.app')

@section('title', 'Редагування туриста')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h2>Редагування туриста</h2>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    Виправте помилки у формі.
                </div>
            @endif

            <form action="{{ route('travelers.update', $traveler->id) }}" method="POST">
                @csrf
                @method('PUT')

                @include('travelers.form')

                <button type="submit" class="btn btn-primary">
                    Оновити
                </button>

                <a href="{{ route('travelers.index') }}" class="btn btn-secondary">
                    Скасувати
                </a>
            </form>
        </div>
    </div>
@endsection
