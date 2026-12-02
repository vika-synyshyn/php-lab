@extends('layouts.app')

@section('title', 'Редагування виїзду')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h2>Редагування виїзду</h2>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    Виправте помилки у формі.
                </div>
            @endif

            <form action="{{ route('departures.update', $departure->id) }}" method="POST">
                @csrf
                @method('PUT')

                @include('departures.form')

                <button type="submit" class="btn btn-primary">
                    Оновити
                </button>

                <a href="{{ route('departures.index') }}" class="btn btn-secondary">
                    Скасувати
                </a>
            </form>
        </div>
    </div>
@endsection
