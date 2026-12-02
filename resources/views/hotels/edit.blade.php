@extends('layouts.app')

@section('title', 'Редагування готелю')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h2>Редагування готелю</h2>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    Виправте помилки у формі.
                </div>
            @endif

            <form action="{{ route('hotels.update', $hotel->id) }}" method="POST">
                @csrf
                @method('PUT')

                @include('hotels.form')

                <button type="submit" class="btn btn-primary">
                    Оновити
                </button>

                <a href="{{ route('hotels.index') }}" class="btn btn-secondary">
                    Скасувати
                </a>
            </form>
        </div>
    </div>
@endsection
