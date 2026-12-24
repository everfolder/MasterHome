@extends('layout.app')
@section('title', 'Управление заявками — Админ-панель')
@section('content')
<div class="container">
    <h3 class="fw-bold mb-1">Управление заявками</h3>
    <p class="text-muted small mb-3">Просмотр всех заявок, фильтрация и блокировка при нарушениях</p>
    @include('admin.nav')

    <div class="card border-0 shadow-sm rounded-4 p-3 mb-4">
        <form action="{{ route('admin.orders') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label small text-muted fw-semibold">Категория</label>
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">Все</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted fw-semibold">Статус</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Все</option>
                    @foreach(['Открыта', 'Выбор исполнителя', 'В работе', 'На проверке', 'Завершена', 'Отменена'] as $st)
                        <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted fw-semibold">Заказчик</label>
                <select name="customer_id" class="form-select form-select-sm">
                    <option value="">Все</option>
                    @foreach($customers as $cust)
                        <option value="{{ $cust->id }}" {{ request('customer_id') == $cust->id ? 'selected' : '' }}>{{ $cust->fio }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted fw-semibold">Город</label>
                <input type="text" name="city" class="form-control form-control-sm" value="{{ request('city') }}" placeholder="Город">
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted fw-semibold">Дата</label>
                <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-brand btn-sm flex-grow-1">Фильтр</button>
                <a href="{{ route('admin.orders') }}" class="btn btn-outline-secondary btn-sm">Сброс</a>
            </div>
        </form>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4">
        @forelse($allOrders as $order)
            <div class="py-3 border-bottom">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                    <div>
                        <div class="fw-bold">
                            #{{ $order->id }} · {{ $order->title }}
                            <span class="badge bg-light text-dark border ms-1">{{ $order->status }}</span>
                            @if($order->is_blocked)
                                <span class="badge bg-danger ms-1">Заблокирована</span>
                            @endif
                        </div>
                        <div class="small text-muted">
                            {{ $order->category->title ?? '—' }} / {{ $order->subcategory->title ?? '—' }}
                            · {{ $order->city }} ({{ $order->address }})
                            · Бюджет: {{ number_format($order->budget_min, 0, '.', ' ') }}–{{ number_format($order->budget_max, 0, '.', ' ') }} ₽
                        </div>
                        <div class="small text-muted">
                            Заказчик: {{ $order->customer->fio ?? '—' }}
                            · Исполнитель: {{ $order->executor->fio ?? 'Не выбран' }}
                            · Создана: {{ $order->created_at->format('d.m.Y H:i') }}
                        </div>
                        <div class="small mt-1">{{ $order->description }}</div>
                    </div>
                    <div class="d-flex gap-1 flex-shrink-0">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="collapse" data-bs-target="#editOrder{{ $order->id }}">Изменить</button>
                        <form action="{{ route('admin.orders.toggle', $order->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ $order->is_blocked ? 'btn-outline-success' : 'btn-outline-warning' }}">
                                {{ $order->is_blocked ? 'Разблокировать' : 'Блок' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Удалить заявку?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Удалить</button>
                        </form>
                    </div>
                </div>
                <div class="collapse mt-3" id="editOrder{{ $order->id }}">
                    <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="p-3 bg-light rounded-3">
                        @csrf
                        @method('PUT')
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Название</label>
                                <input type="text" name="title" class="form-control form-control-sm" value="{{ $order->title }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Город</label>
                                <input type="text" name="city" class="form-control form-control-sm" value="{{ $order->city }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Статус</label>
                                <select name="status" class="form-select form-select-sm">
                                    @foreach(['Открыта', 'Выбор исполнителя', 'В работе', 'На проверке', 'Завершена', 'Отменена'] as $st)
                                        <option value="{{ $st }}" {{ $order->status == $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Адрес</label>
                                <input type="text" name="address" class="form-control form-control-sm" value="{{ $order->address }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Бюджет от, ₽</label>
                                <input type="number" name="budget_min" class="form-control form-control-sm" value="{{ $order->budget_min }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Бюджет до, ₽</label>
                                <input type="number" name="budget_max" class="form-control form-control-sm" value="{{ $order->budget_max }}" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Описание</label>
                                <textarea name="description" rows="2" class="form-control form-control-sm" required>{{ $order->description }}</textarea>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-brand btn-sm px-3">Сохранить</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-muted small mb-0">Заявок не найдено.</p>
        @endforelse
        <div class="mt-3">{{ $allOrders->links() }}</div>
    </div>
</div>
@endsection
