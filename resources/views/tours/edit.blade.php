@extends('layouts.app')

@section('title', 'Редагування туристичної пропозиції')

@section('content')
    <div class="card shadow-sm">

        <div class="card-header">
            <h2>
                Редагування туристичної пропозиції #{{ $tour->id }}
            </h2>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    Виправте помилки у формі.
                </div>
            @endif

            <form
                action="{{ route('tours.update', $tour->id) }}"
                method="POST"
            >

                @csrf
                @method('PUT')

                @include('tours.form')

                <button type="submit" class="btn btn-primary">
                    Оновити
                </button>

                <a href="{{ route('tours.index') }}"
                    class="btn btn-secondary">
                    Скасувати
                </a>

            </form>

        </div>
    </div>
@endsection