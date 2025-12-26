@extends('layout.app')

@section('title')
    Авторизация
@endsection

@section('content')

    <div class="container d-flex justify-content-center align-items-center py-5">

        <div class="card border-1 p-4 rounded-1" style="max-width: 100vh; width: 100%;">

            <h2 class="text-center fw-bold mb-4">Войти в аккаунт</h2>

            <form action="{{ route('auth') }}" method="post">
                @csrf
                @method('post')
                <div class="form-floating mb-3">
                    <input type="text" class="form-control rounded @error('login') is-invalid @enderror" id="login" name="login" placeholder="">
                    <label for="login">Логин</label>
                    @error('login')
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

                <button class="btn btn-primary w-100 rounded py-2 fw-semibold">
                    Войти
                </button>
            </form>


        </div>

    </div>

@endsection
