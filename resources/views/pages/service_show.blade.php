@extends('layout.app')
@section('title', $service->title . ' — МастерДом')
@section('content')
<div class="container">
    <div class="small text-muted mb-2">
        <a href="{{ route('home') }}" class="text-decoration-none text-muted">Главная</a> /
        <a href="{{ route('services') }}" class="text-decoration-none text-muted">Услуги</a> /
        {{ $service->title }}
    </div>
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <div class="text-uppercase small fw-bold text-brand mb-1">
            {{ $service->subcategory->category->title ?? '' }} · {{ $service->subcategory->title ?? '' }}
        </div>
        <h2 class="fw-bold mb-2">{{ $service->title }}</h2>
        <p class="text-muted mb-0">{{ $service->description }}</p>
    </div>

    <h5 class="fw-bold mb-3">Исполнители, предоставляющие эту услугу ({{ $offers->count() }})</h5>
    @forelse($offers as $offer)
        @php
            $profile = $offer->user->executorProfile;
            $avgRating = round($offer->user->reviewsReceived->where('is_hidden', false)->avg('rating') ?? 0, 1);
        @endphp
        <div class="card border-0 shadow-sm rounded-4 p-3 mb-3">
            <div class="row align-items-center g-3">
                <div class="col">
                    <div class="fw-bold">
                        {{ $profile->org_name ?: $offer->user->fio }}
                        <span class="text-warning small ms-1">★ {{ $avgRating > 0 ? $avgRating : 'Новый' }}</span>
                    </div>
                    <div class="small text-muted mb-1">{{ $profile->city ?? '' }}</div>
                    <div class="small text-muted mb-1">{{ $offer->description }}</div>
                    <div class="small">Стоимость от <strong>{{ number_format($offer->min_price, 0, '.', ' ') }} ₽</strong> / {{ $offer->unit }}</div>
                </div>
                <div class="col-md-auto">
                    <a href="{{ route('executors.show', $offer->user_id) }}" class="btn btn-brand btn-sm px-4">Профиль</a>
                </div>
            </div>
        </div>
    @empty
        <div class="card border-0 shadow-sm rounded-4 p-4 text-center text-muted small">
            Пока нет одобренных исполнителей по этой услуге.
        </div>
    @endforelse
</div>
@endsection
