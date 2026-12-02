@extends('layouts.app')

@section('title', 'Створення користувача')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h2>Створення користувача</h2>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    Виправте помилки у формі.
                </div>
            @endif

            <form action="{{ route('users.store') }}" method="POST">
                @csrf


                @include('users.form')

                <button type="submit" class="btn btn-primary">
                    Зберегти
                </button>

                <a href="{{ route('users.index') }}" class="btn btn-secondary">
                    Скасувати
                </a>
            </form>
        </div>
    </div>
@endsection
