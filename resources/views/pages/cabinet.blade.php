@extends('layout.app')

@section('title', 'Личный кабинет — МастерДом')

@section('content')
<div class="container">
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <h4 class="fw-bold mb-3">Личный кабинет</h4>

            @auth
                <p class="mb-1"><strong>ФИО:</strong> {{ auth()->user()->fio }}</p>
                <p class="mb-1"><strong>Логин:</strong> {{ auth()->user()->login }}</p>
                <p class="mb-1"><strong>Email:</strong> {{ auth()->user()->email }}</p>
                <p class="mb-0">
                    <strong>Роль:</strong>
                    @if(auth()->user()->role == 2)
                        Администратор
                    @elseif(auth()->user()->role == 1)
                        Исполнитель
                    @else
                        Заказчик
                    @endif
                </p>
            @endauth
        </div>
    </div>
</div>
@endsection
