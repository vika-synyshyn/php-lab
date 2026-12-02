@extends('layouts.app')

@section('title', 'Вхід до системи')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h2>Вхід до системи</h2>
                </div>

                <div class="card-body">
                    <form action="{{ route('login.store') }}" method="POST">
                        @csrf

                        <x-form.input
                            name="email"
                            label="Електронна адреса"
                            type="email"
                            maxlength="255"
                            autocomplete="email"
                            required
                        />

                        <x-form.input
                            name="password"
                            label="Пароль"
                            type="password"
                            autocomplete="current-password"
                            required
                        />

                        <div class="form-check mb-3">
                            <input
                                type="checkbox"
                                class="form-check-input"
                                name="remember"
                                id="remember"
                            >
                            <label for="remember" class="form-check-label">
                                Запам’ятати мене
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Увійти
                        </button>

                        <a href="{{ route('register') }}" class="btn btn-secondary">
                            Реєстрація
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
