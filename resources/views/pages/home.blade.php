@extends('layout.app')
@section('title', 'Главная — МастерДом')
@section('content')
<div class="container">
    <div class="hero-box p-4 p-md-5 mb-5">
        <div class="hero-circle d-none d-md-block"></div>
        <div class="position-relative" style="max-width: 880px;">
            <div class="text-uppercase small fw-bold text-brand mb-2" style="letter-spacing: 0.06em;">Платформа проверенных специалистов</div>
            <h1 class="display-5 fw-bold mb-3" style="line-height: 1.15; max-width: 560px;">Дом начинается с <span class="text-brand">хороших мастеров</span></h1>
            <p class="text-muted mb-4" style="max-width: 540px;">
                Найдите исполнителя для ремонта, строительства и домашних задач. Сравнивайте предложения и выбирайте тех, кому доверяете.
            </p>
            <form action="{{ route('services') }}" method="GET" class="bg-white p-3 rounded-4 shadow-sm">
                <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-end gap-2">
                    <div class="flex-grow-1">
                        <label class="form-label small text-muted fw-semibold mb-1" style="font-size: 11px;">ЧТО НУЖНО СДЕЛАТЬ?</label>
                        <input type="text" name="q" class="form-control rounded-3" placeholder="Например, ремонт кухни">
                    </div>
                    <div style="min-width: 190px;">
                        <label class="form-label small text-muted fw-semibold mb-1" style="font-size: 11px;">КАТЕГОРИЯ</label>
                        <select name="category_id" class="form-select rounded-3">
                            <option value="">Все категории</option>
                            @foreach($allCategories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="min-width: 170px;">
                        <label class="form-label small text-muted fw-semibold mb-1" style="font-size: 11px;">ГОРОД</label>
                        <input type="text" name="city" class="form-control rounded-3" placeholder="Ваш город">
                    </div>
                    <div class="flex-shrink-0">
                        <button type="submit" class="btn btn-brand w-100 px-4 py-2 fw-semibold rounded-3 text-nowrap">Найти мастера →</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-end mb-3">
        <div>
            <div class="text-uppercase small fw-bold text-brand">Выберите направление</div>
            <h3 class="fw-bold mb-1">Популярные услуги</h3>
            <p class="text-muted small mb-0">То, что чаще всего заказывают на платформе</p>
        </div>
        <a href="{{ route('services') }}" class="text-brand text-decoration-none fw-semibold small">Все категории →</a>
    </div>
    <div class="row g-3 mb-5">
        @forelse($categories as $category)
            <div class="col-sm-6 col-lg-3">
                <a href="{{ route('services', ['category_id' => $category->id]) }}" class="text-decoration-none text-dark">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
                        @if($category->image_path)
                            <img src="{{ asset($category->image_path) }}" class="rounded-3 mb-3" style="width: 44px; height: 44px; object-fit: cover;" alt="{{ $category->title }}">
                        @else
                            <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-light mb-3" style="width: 44px; height: 44px;">
                                🛠️
                            </div>
                        @endif
                        <h6 class="fw-bold mb-1">{{ $category->title }}</h6>
                        <p class="text-muted small mb-3">{{ \Illuminate\Support\Str::limit($category->description, 60) }}</p>
                        <div class="mt-auto text-brand small fw-semibold">Перейти к услугам →</div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 p-4 text-center text-muted small">
                    Категории услуг пока не добавлены.
                </div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-between align-items-end mb-3">
        <div>
            <div class="text-uppercase small fw-bold text-brand">Нам доверяют</div>
            <h3 class="fw-bold mb-1">Популярные исполнители</h3>
            <p class="text-muted small mb-0">Специалисты с высоким рейтингом и опытом</p>
        </div>
        <a href="{{ route('executors') }}" class="text-brand text-decoration-none fw-semibold small">Все исполнители →</a>
    </div>
    <div class="row g-3 mb-5">
        @forelse($executors as $exec)
            @php
                $avgRating = round($exec->user->reviewsReceived->where('is_hidden', false)->avg('rating') ?? 0, 1);
                $minPrice = $exec->user->executorServices->min('min_price');
            @endphp
            <div class="col-md-4">
                <a href="{{ route('executors.show', $exec->id) }}" class="text-decoration-none text-dark">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                        <div class="p-3" style="background: linear-gradient(135deg, #e7efe9, #f5efe6); height: 90px;">
                            @if($exec->avatar_path)
                                <img src="{{ asset($exec->avatar_path) }}" class="rounded-3 bg-white shadow-sm" style="width: 56px; height: 56px; object-fit: cover;" alt="{{ $exec->org_name ?: $exec->user->fio }}">
                            @else
                                <div class="rounded-3 bg-white shadow-sm d-inline-flex align-items-center justify-content-center fw-bold fs-5 text-secondary" style="width: 56px; height: 56px;">
                                    {{ mb_substr($exec->user->fio, 0, 2) }}
                                </div>
                            @endif
                        </div>
                        <div class="card-body">
                            <h6 class="fw-bold mb-1">{{ $exec->org_name ?: $exec->user->fio }}</h6>
                            <div class="small text-muted mb-2">
                                <span class="text-warning fw-semibold">★ {{ $avgRating > 0 ? $avgRating : 'Новый' }}</span>
                                · {{ $exec->city }}
                            </div>
                            <div class="mb-3">
                                @if($exec->category)
                                    <span class="badge bg-light text-secondary fw-normal">{{ $exec->category->title }}</span>
                                @endif
                            </div>
                            <div class="fw-bold">
                                @if($minPrice)
                                    от {{ number_format($minPrice, 0, '.', ' ') }} ₽ <span class="text-muted fw-normal small">/ услуга</span>
                                @else
                                    <span class="text-muted fw-normal small">Цена по договорённости</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 p-4 text-center text-muted small">
                    Проверенные исполнители скоро появятся здесь.
                </div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-between align-items-end mb-3">
        <div>
            <div class="text-uppercase small fw-bold text-brand">Свежие задачи</div>
            <h3 class="fw-bold mb-1">Открытые заявки</h3>
            <p class="text-muted small mb-0">Заказчики уже ищут специалистов</p>
        </div>
        <a href="{{ route('registration') }}" class="text-brand text-decoration-none fw-semibold small">Разместить заявку →</a>
    </div>
    <div class="row g-3 mb-5">
        @forelse($orders as $order)
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-light text-secondary fw-normal">{{ $order->category->title ?? 'Услуга' }}</span>
                        <span class="badge rounded-pill" style="background-color: #e6f4ee; color: #108a65;">{{ $order->status }}</span>
                    </div>
                    <h6 class="fw-bold mb-2">{{ $order->title }}</h6>
                    <p class="text-muted small mb-3">{{ \Illuminate\Support\Str::limit($order->description, 90) }}</p>
                    <div class="mt-auto d-flex justify-content-between align-items-center pt-2 border-top small">
                        <span class="fw-bold">{{ number_format($order->budget_min, 0, '.', ' ') }}–{{ number_format($order->budget_max, 0, '.', ' ') }} ₽</span>
                        <span class="text-muted">{{ $order->city }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 p-4 text-center text-muted small">
                    Открытых заявок пока нет.
                </div>
            </div>
        @endforelse
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h6 class="fw-bold text-brand mb-2">1. Создайте заявку</h6>
                <p class="text-muted small mb-0">Опишите задачу, укажите бюджет и город — мастера сами откликнутся с предложениями.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h6 class="fw-bold text-brand mb-2">2. Выберите мастера</h6>
                <p class="text-muted small mb-0">Сравните цены, сроки, портфолио и честные отзывы от других заказчиков.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h6 class="fw-bold text-brand mb-2">3. Контролируйте этапы</h6>
                <p class="text-muted small mb-0">Отслеживайте выполнение каждого этапа и подтверждайте результат работы.</p>
            </div>
        </div>
    </div>
</div>
@endsection
