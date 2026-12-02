@extends('layouts.app')

@section('title', 'Створення туристичної пропозиції')

@section('content')
    <div class="card shadow-sm">

        <div class="card-header">
            <h2>Створення туристичної пропозиції</h2>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    Виправте помилки у формі.
                </div>
            @endif

            <form action="{{ route('tours.store') }}" method="POST">

                @csrf

                @include('tours.form')

                <button type="submit" class="btn btn-success">
                    Зберегти
                </button>

                <a href="{{ route('tours.index') }}"
                    class="btn btn-secondary">
                    Скасувати
                </a>

            </form>

        </div>
    </div>
@endsection