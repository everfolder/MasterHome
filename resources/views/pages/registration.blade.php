@extends('layout.app')

@section('title', 'Регистрация — МастерДом')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-1">Регистрация</h4>
                    <p class="text-muted small mb-4">Создайте аккаунт заказчика или исполнителя</p>

                    @if($errors->any())
                        <div class="alert alert-danger py-2 small">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('register') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="fio" class="form-label small fw-semibold">ФИО *</label>
                            <input type="text" name="fio" id="fio" class="form-control"
                                   value="{{ old('fio') }}" placeholder="Иванов Иван Иванович" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="login" class="form-label small fw-semibold">Логин *</label>
                                <input type="text" name="login" id="login" class="form-control"
                                       value="{{ old('login') }}" placeholder="ivan-master" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label small fw-semibold">Телефон *</label>
                                <input type="text" name="phone" id="phone" class="form-control"
                                       value="{{ old('phone') }}" placeholder="89001234567" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label small fw-semibold">Email *</label>
                            <input type="email" name="email" id="email" class="form-control"
                                   value="{{ old('email') }}" placeholder="name@example.com" required>
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label small fw-semibold">Тип аккаунта *</label>
                            <select name="role" id="role" class="form-select" required>
                                <option value="0" {{ old('role') == '0' ? 'selected' : '' }}>Заказчик</option>
                                <option value="1" {{ old('role') == '1' ? 'selected' : '' }}>Исполнитель</option>
                            </select>
                        </div>

                        <div id="executor-fields" class="p-3 bg-light rounded-3 mb-3" style="display: none;">
                            <div class="small fw-semibold mb-2 text-muted">Дополнительно для исполнителя</div>
                            <div class="mb-2">
                                <label for="org_name" class="form-label small">Название организации (необязательно)</label>
                                <input type="text" name="org_name" id="org_name" class="form-control form-control-sm"
                                       value="{{ old('org_name') }}">
                            </div>
                            <div class="mb-2">
                                <label for="city" class="form-label small">Город *</label>
                                <input type="text" name="city" id="city" class="form-control form-control-sm"
                                       value="{{ old('city') }}">
                            </div>
                            <div>
                                <label for="category_id" class="form-label small">Основная категория услуг *</label>
                                <select name="category_id" id="category_id" class="form-select form-select-sm">
                                    <option value="">Выберите категорию</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label small fw-semibold">Пароль *</label>
                                <input type="password" name="password" id="password" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="password_repeat" class="form-label small fw-semibold">Повтор пароля *</label>
                                <input type="password" name="password_repeat" id="password_repeat" class="form-control" required>
                            </div>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="rules" id="rules" value="1" required>
                            <label class="form-check-label small" for="rules">
                                Согласен с правилами использования платформы *
                            </label>
                        </div>

                        <button type="submit" class="btn btn-brand w-100 py-2">Зарегистрироваться</button>
                    </form>

                    <div class="text-center mt-3 small text-muted">
                        Уже есть аккаунт? <a href="{{ route('auth') }}" class="text-brand text-decoration-none">Войти</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const roleSelect = document.getElementById('role');
    const executorFields = document.getElementById('executor-fields');
    const cityInput = document.getElementById('city');
    const categorySelect = document.getElementById('category_id');

    function toggleExecutorFields() {
        const isExecutor = roleSelect.value === '1';
        executorFields.style.display = isExecutor ? 'block' : 'none';
        cityInput.required = isExecutor;
        categorySelect.required = isExecutor;
    }

    roleSelect.addEventListener('change', toggleExecutorFields);
    toggleExecutorFields();
</script>
@endsection
