@extends('layout.app')
@section('title', ($profile->org_name ?: $profile->user->fio) . ' — МастерДом')
@section('content')
@php
    $avgRating = round($reviews->avg('rating') ?? 0, 1);
@endphp
<div class="container">
    <div class="small text-muted mb-3">
        <a href="{{ route('home') }}" class="text-decoration-none text-muted">Главная</a> /
        <a href="{{ route('executors') }}" class="text-decoration-none text-muted">Исполнители</a> /
        {{ $profile->org_name ?: $profile->user->fio }}
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <div class="row align-items-center g-3">
            <div class="col-auto">
                @if($profile->avatar_path)
                    <img src="{{ asset($profile->avatar_path) }}" class="rounded-4 border" style="width: 96px; height: 96px; object-fit: cover;" alt="{{ $profile->org_name ?: $profile->user->fio }}">
                @else
                    <div class="rounded-4 d-flex align-items-center justify-content-center fw-bold fs-2 text-secondary"
                         style="width: 96px; height: 96px; background: linear-gradient(135deg, #e7efe9, #f5efe6);">
                        {{ mb_substr($profile->user->fio, 0, 2) }}
                    </div>
                @endif
            </div>
            <div class="col">
                <div class="text-uppercase small fw-bold text-brand mb-1">Проверенный исполнитель</div>
                <h3 class="fw-bold mb-1">{{ $profile->org_name ?: $profile->user->fio }}</h3>
                <div class="small text-muted mb-3">
                    {{ $profile->city }} · <span class="text-warning fw-semibold">★ {{ $avgRating > 0 ? $avgRating : 'Нет оценок' }} / 5.0</span> · ✓ Профиль подтверждён
                </div>
                <div class="d-flex gap-4">
                    <div>
                        <div class="fw-bold fs-5">{{ $completedCount }}</div>
                        <div class="small text-muted">завершённых заказов</div>
                    </div>
                    <div>
                        <div class="fw-bold fs-5">{{ $reviews->count() }}</div>
                        <div class="small text-muted">отзывов</div>
                    </div>
                </div>
            </div>
            <div class="col-md-auto">
                <a href="{{ auth()->check() ? route('cabinet') : route('auth') }}" class="btn btn-brand px-4">+ Предложить заказ</a>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <div class="text-uppercase small fw-bold text-brand mb-1">О специалисте</div>
                <h5 class="fw-bold mb-3">Обо мне</h5>
                <p class="text-muted small mb-3">{{ $profile->description }}</p>
                <div class="small text-muted mb-2"><strong>Контакты:</strong> {{ $profile->contacts }}</div>
                @if($profile->category)
                    <div><span class="badge bg-light text-secondary fw-normal">{{ $profile->category->title }}</span></div>
                @endif
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <div class="text-uppercase small fw-bold text-brand mb-1">Условия</div>
                <h5 class="fw-bold mb-3">Услуги и стоимость</h5>
                @forelse($profile->user->executorServices as $es)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom small">
                        <span>{{ $es->service->title ?? 'Услуга' }}</span>
                        <strong>от {{ number_format($es->min_price, 0, '.', ' ') }} ₽ / {{ $es->unit }}</strong>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Услуги пока не добавлены.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="mb-4">
        <div class="text-uppercase small fw-bold text-brand">Примеры работ</div>
        <h5 class="fw-bold mb-1">Портфолио</h5>
        <p class="text-muted small mb-3">Некоторые проекты, выполненные специалистом</p>
        <div class="row g-3">
            @forelse($profile->portfolioImages as $img)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <img src="{{ asset($img->image_path) }}" class="img-fluid" style="height: 180px; object-fit: cover;" alt="Работа">
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 p-3 text-muted small">Фотографии работ пока не загружены.</div>
                </div>
            @endforelse
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <div class="text-uppercase small fw-bold text-brand">Мнение заказчиков</div>
                <h5 class="fw-bold mb-0">Отзывы <span class="text-warning">★ {{ $avgRating > 0 ? $avgRating : '—' }}</span></h5>
            </div>
            <span class="small text-muted">{{ $reviews->count() }} отзывов</span>
        </div>
        @forelse($reviews as $review)
            <div class="py-3 border-top">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <strong class="small">{{ $review->customer->fio ?? 'Заказчик' }}</strong>
                    <span class="text-warning small">{{ str_repeat('★', $review->rating) }}</span>
                </div>
                <p class="text-muted small mb-1">{{ $review->comment }}</p>
                <div class="small text-muted">{{ $review->created_at->format('d.m.Y') }}</div>
            </div>
        @empty
            <p class="text-muted small mb-0">Отзывов пока нет.</p>
        @endforelse
    </div>
</div>
@endsection
