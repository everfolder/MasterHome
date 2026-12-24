@extends('layout.app')
@section('title', 'Исполнители — МастерДом')
@section('content')
<div class="container">
    <div class="small text-muted mb-2">
        <a href="{{ route('home') }}" class="text-decoration-none text-muted">Главная</a> / Исполнители
    </div>
    <div class="mb-4">
        <div class="text-uppercase small fw-bold text-brand">Проверенные мастера</div>
        <h2 class="fw-bold mb-1">Каталог исполнителей</h2>
        <p class="text-muted small mb-0">Выберите специалиста по категории, городу и отзывам заказчиков.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <h6 class="fw-bold mb-3">Фильтры</h6>
                <form action="{{ route('executors') }}" method="GET">
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">ПОИСК</label>
                        <input type="text" name="q" class="form-control form-control-sm" value="{{ request('q') }}" placeholder="Имя или организация">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">КАТЕГОРИЯ</label>
                        <select name="category_id" class="form-select form-select-sm">
                            <option value="">Все категории</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">ГОРОД</label>
                        <input type="text" name="city" class="form-control form-control-sm" value="{{ request('city') }}" placeholder="Нижний Новгород">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">РЕЙТИНГ</label>
                        <select name="rating_min" class="form-select form-select-sm">
                            <option value="">Любой</option>
                            <option value="4.5" {{ request('rating_min') == '4.5' ? 'selected' : '' }}>от 4.5 ★</option>
                            <option value="4" {{ request('rating_min') == '4' ? 'selected' : '' }}>от 4 ★</option>
                            <option value="3" {{ request('rating_min') == '3' ? 'selected' : '' }}>от 3 ★</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">СТОИМОСТЬ, ₽</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" name="price_min" class="form-control form-control-sm" value="{{ request('price_min') }}" placeholder="От">
                            </div>
                            <div class="col-6">
                                <input type="number" name="price_max" class="form-control form-control-sm" value="{{ request('price_max') }}" placeholder="До">
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-brand btn-sm w-100 mb-2 py-2">Применить</button>
                    <a href="{{ route('executors') }}" class="btn btn-outline-secondary btn-sm w-100 py-2">Сбросить</a>
                </form>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="text-muted small mb-3">Найдено <strong>{{ $executors->total() }}</strong> исполнителей</div>
            @forelse($executors as $exec)
                @php
                    $avgRating = round($exec->user->reviewsReceived->where('is_hidden', false)->avg('rating') ?? 0, 1);
                    $minPrice = $exec->user->executorServices->min('min_price');
                @endphp
                <div class="card border-0 shadow-sm rounded-4 p-3 mb-3">
                    <div class="row align-items-center g-3">
                        <div class="col-auto">
                            @if($exec->avatar_path)
                                <img src="{{ asset($exec->avatar_path) }}" class="rounded-3 border" style="width: 84px; height: 84px; object-fit: cover;" alt="{{ $exec->org_name ?: $exec->user->fio }}">
                            @else
                                <div class="rounded-3 d-flex align-items-center justify-content-center fw-bold fs-4 text-secondary"
                                     style="width: 84px; height: 84px; background: linear-gradient(135deg, #e7efe9, #f5efe6);">
                                    {{ mb_substr($exec->user->fio, 0, 2) }}
                                </div>
                            @endif
                        </div>
                        <div class="col">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <h6 class="fw-bold mb-0">{{ $exec->org_name ?: $exec->user->fio }}</h6>
                                <span class="text-warning small fw-semibold">★ {{ $avgRating > 0 ? $avgRating : 'Новый' }}</span>
                            </div>
                            <div class="small text-muted mb-2">{{ $exec->city }} · ✓ Профиль проверен</div>
                            <p class="small text-muted mb-2">{{ \Illuminate\Support\Str::limit($exec->description, 140) }}</p>
                            <div class="d-flex flex-wrap gap-1 mb-2">
                                @if($exec->category)
                                    <span class="badge bg-light text-secondary fw-normal">{{ $exec->category->title }}</span>
                                @endif
                                @foreach($exec->user->executorServices->take(3) as $es)
                                    @if($es->service)
                                        <span class="badge bg-light text-secondary fw-normal">{{ $es->service->title }}</span>
                                    @endif
                                @endforeach
                            </div>
                            @if($minPrice)
                                <div class="small">Стоимость услуг от <strong>{{ number_format($minPrice, 0, '.', ' ') }} ₽</strong></div>
                            @endif
                        </div>
                        <div class="col-md-auto text-md-end">
                            <a href="{{ route('executors.show', $exec->id) }}" class="btn btn-brand btn-sm px-4">Профиль</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card border-0 shadow-sm rounded-4 p-4 text-center text-muted">
                    Исполнители не найдены.
                </div>
            @endforelse

            <div class="mt-3">
                {{ $executors->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
