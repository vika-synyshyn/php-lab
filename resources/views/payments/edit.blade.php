@extends('layouts.app')

@section('title', 'Редагування платежу')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h2>Редагування платежу</h2>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    Виправте помилки у формі.
                </div>
            @endif

            <form action="{{ route('payments.update', $payment->id) }}" method="POST">
                @csrf
                @method('PUT')

                @include('payments.form')

                <button type="submit" class="btn btn-primary">
                    Оновити
                </button>

                <a href="{{ route('payments.index') }}" class="btn btn-secondary">
                    Скасувати
                </a>
            </form>
        </div>
    </div>
@endsection
