@extends('layout.app')

@section('title', 'Вход — МастерДом')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-1">Вход в аккаунт</h4>
                    <p class="text-muted small mb-4">Введите логин и пароль для продолжения</p>

                    @if($errors->any())
                        <div class="alert alert-danger py-2 small">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="login" class="form-label small fw-semibold">Логин</label>
                            <input type="text" name="login" id="login"
                                   class="form-control" value="{{ old('login') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label small fw-semibold">Пароль</label>
                            <input type="password" name="password" id="password"
                                   class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-brand w-100 py-2">Войти</button>
                    </form>

                    <div class="text-center mt-3 small text-muted">
                        Нет аккаунта? <a href="{{ route('registration') }}" class="text-brand text-decoration-none">Зарегистрироваться</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
