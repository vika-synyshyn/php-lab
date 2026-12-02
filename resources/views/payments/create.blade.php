@extends('layouts.app')

@section('title', 'Створення платежу')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h2>Створення платежу</h2>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    Виправте помилки у формі.
                </div>
            @endif

            <form action="{{ route('payments.store') }}" method="POST">
                @csrf


                @include('payments.form')

                <button type="submit" class="btn btn-primary">
                    Зберегти
                </button>

                <a href="{{ route('payments.index') }}" class="btn btn-secondary">
                    Скасувати
                </a>
            </form>
        </div>
    </div>
@endsection
