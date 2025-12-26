@extends('layout.app')

@section('title')
    Регистрация
@endsection

@section('content')

    <div class="container d-flex justify-content-center align-items-center py-5">

        <div class="card border-1 p-4 rounded-1" style="max-width: 100vh; width: 100%;">

            <h2 class="text-center fw-bold mb-4">Создать аккаунт</h2>

            <form action="{{ route('reg') }}" method="post">
                @csrf
                @method('post')
                <div class="form-floating mb-3">
                    <input type="text" class="form-control rounded @error('surname') is-invalid @enderror" id="surname" name="surname" placeholder="">
                    <label for="surname">Фамилия</label>
                    @error('surname')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-floating mb-3">
                    <input type="text" class="form-control rounded @error('name') is-invalid @enderror" id="name" name="name" placeholder="">
                    <label for="name">Имя</label>
                    @error('name')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-floating mb-3">
                    <input type="text" class="form-control rounded @error('login') is-invalid @enderror" id="login" name="login" placeholder="">
                    <label for="login">Логин</label>
                    @error('login')
                     <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-floating mb-3">
                    <input type="email" class="form-control rounded @error('email') is-invalid @enderror" id="email" name="email" placeholder="">
                    <label for="email">Email</label>
                    @error('password')
                     <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-floating mb-3">
                    <input type="password" class="form-control rounded @error('password') is-invalid @enderror" id="password" name="password" placeholder="">
                    <label for="password">Пароль</label>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-floating mb-4">
                    <input type="password" class="form-control rounded @error('password') is-invalid @enderror" id="password_confirmation" name="password_confirmation"
                           placeholder="">
                    <label for="password_confirmation">Повторите пароль</label>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-primary w-100 rounded py-2 fw-semibold @error('password') is-invalid @enderror">
                    Зарегистрироваться
                </button>
            </form>

            <p class="text-center mt-3">
                Уже есть аккаунт?
                <a href="{{ route('auth') }}" class="text-decoration-none fw-semibold">Войти</a>
            </p>

        </div>

    </div>

@endsection
