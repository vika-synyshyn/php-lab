@extends('layouts.app')

@section('title', 'Реєстрація')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h2>Реєстрація</h2>
                </div>

                <div class="card-body">
                    <form action="{{ route('register.store') }}" method="POST">
                        @csrf

                        <x-form.input
                            name="full_name"
                            label="Повне ім’я"
                            maxlength="255"
                            required
                        />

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
                            minlength="8"
                            maxlength="72"
                            autocomplete="new-password"
                            required
                        />

                        <x-form.input
                            name="password_confirmation"
                            label="Підтвердження пароля"
                            type="password"
                            minlength="8"
                            maxlength="72"
                            autocomplete="new-password"
                            required
                        />

                        <button type="submit" class="btn btn-primary">
                            Зареєструватися
                        </button>

                        <a href="{{ route('login') }}" class="btn btn-secondary">
                            Увійти
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
