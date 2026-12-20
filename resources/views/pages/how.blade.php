@extends('layout.app')
@section('title', 'Как это работает — МастерДом')
@section('content')
<div class="container">
    <div class="text-center mb-5">
        <div class="text-uppercase small fw-bold text-brand mb-1">Пошаговая инструкция</div>
        <h2 class="fw-bold mb-2">КАК РАБОТАЕТ МАСТЕРДОМ</h2>
        <p class="text-muted mb-0">Два пользовательских сценария: заказчик и исполнитель</p>
    </div>

    {{-- Сценарий заказчика --}}
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4" style="background-color: #e6f4ee;">
        <span class="badge rounded-pill px-3 py-2 mb-3 align-self-start" style="background-color: #108a65;">ЗАКАЗЧИК</span>
        <div class="row g-3 text-center">
            @php
                $customerSteps = [
                    '1. Регистрация',
                    '2. Создание заявки',
                    '3. Получение предложений',
                    '4. Выбор исполнителя',
                    '5. Контроль этапов работ',
                    '6. Приёмка заказа',
                    '7. Отзыв',
                ];
            @endphp
            @foreach($customerSteps as $step)
                <div class="col-6 col-md-4 col-lg">
                    <div class="bg-white rounded-4 p-3 h-100 shadow-sm d-flex align-items-center justify-content-center fw-semibold small">
                        {{ $step }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Сценарий исполнителя --}}
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4" style="background-color: #e8f1fb;">
        <span class="badge rounded-pill bg-primary px-3 py-2 mb-3 align-self-start">ИСПОЛНИТЕЛЬ</span>
        <div class="row g-3 text-center">
            @php
                $executorSteps = [
                    '1. Регистрация',
                    '2. Заполнение профиля',
                    '3. Модерация профиля',
                    '4. Добавление услуг',
                    '5. Отклик на заявку',
                    '6. Выполнение этапов',
                    '7. Передача заказа на проверку',
                ];
            @endphp
            @foreach($executorSteps as $step)
                <div class="col-6 col-md-4 col-lg">
                    <div class="bg-white rounded-4 p-3 h-100 shadow-sm d-flex align-items-center justify-content-center fw-semibold small">
                        {{ $step }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Завершение заказа --}}
    <div class="card border-0 shadow-sm rounded-4 p-4" style="background-color: #eef3f8;">
        <div class="text-center mb-3">
            <span class="badge rounded-pill bg-dark px-4 py-2">ЗАВЕРШЕНИЕ ЗАКАЗА</span>
        </div>
        <div class="row g-3 text-center">
            <div class="col-md-3">
                <div class="bg-white rounded-4 p-3 h-100 shadow-sm small fw-semibold">Исполнитель завершает работы</div>
            </div>
            <div class="col-md-3">
                <div class="bg-white rounded-4 p-3 h-100 shadow-sm small fw-semibold">Заказчик проверяет результат</div>
            </div>
            <div class="col-md-3">
                <div class="bg-white rounded-4 p-3 h-100 shadow-sm small fw-semibold">Заказ завершён</div>
            </div>
            <div class="col-md-3">
                <div class="bg-white rounded-4 p-3 h-100 shadow-sm small fw-semibold">Заказчик оставляет отзыв</div>
            </div>
        </div>
    </div>
</div>
@endsection
