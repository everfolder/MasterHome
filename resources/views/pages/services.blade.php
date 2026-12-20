@extends('layout.app')
@section('title', 'Каталог услуг — МастерДом')
@section('content')
<div class="container">
    <div class="small text-muted mb-2">
        <a href="{{ route('home') }}" class="text-decoration-none text-muted">Главная</a> / Каталог услуг
    </div>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
        <div>
            <div class="text-uppercase small fw-bold text-brand">Найдите подходящего специалиста</div>
            <h2 class="fw-bold mb-1">Каталог услуг</h2>
            <p class="text-muted small mb-0">Сравните предложения, опыт и отзывы, чтобы выбрать мастера для вашей задачи.</p>
        </div>
        <a href="{{ auth()->check() ? route('cabinet') : route('registration') }}" class="btn btn-brand px-4">+ Создать заявку</a>
    </div>

    <div class="row g-4">
        {{-- Сайдбар фильтров --}}
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <h6 class="fw-bold mb-3">Фильтры</h6>
                <form action="{{ route('services') }}" method="GET">
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">ПОИСК</label>
                        <input type="text" name="q" class="form-control form-control-sm" value="{{ request('q') }}" placeholder="Название или слово">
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
                        <label class="form-label small text-muted fw-semibold">ПОДКАТЕГОРИЯ</label>
                        <select name="subcategory_id" class="form-select form-select-sm">
                            <option value="">Любая</option>
                            @foreach($subcategories as $sub)
                                <option value="{{ $sub->id }}" {{ request('subcategory_id') == $sub->id ? 'selected' : '' }}>{{ $sub->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">ГОРОД</label>
                        <input type="text" name="city" class="form-control form-control-sm" value="{{ request('city') }}" placeholder="Нижний Новгород">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">СТОИМОСТЬ ОТ, ₽</label>
                        <input type="number" name="price_min" class="form-control form-control-sm" value="{{ request('price_min') }}" placeholder="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">СТОИМОСТЬ ДО, ₽</label>
                        <input type="number" name="price_max" class="form-control form-control-sm" value="{{ request('price_max') }}" placeholder="10000">
                    </div>
                    <button type="submit" class="btn btn-brand btn-sm w-100 mb-2 py-2">Применить фильтры</button>
                    <a href="{{ route('services') }}" class="btn btn-outline-secondary btn-sm w-100 py-2">Сбросить</a>
                </form>
            </div>
        </div>

        {{-- Список предложений --}}
        <div class="col-lg-9">
            <div class="text-muted small mb-3">Найдено <strong>{{ $services->total() }}</strong> предложений</div>
            @forelse($services as $item)
                @php
                    $profile = $item->user->executorProfile;
                    $avgRating = round($item->user->reviewsReceived->where('is_hidden', false)->avg('rating') ?? 0, 1);
                @endphp
                <div class="card border-0 shadow-sm rounded-4 p-3 mb-3">
                    <div class="row align-items-center g-3">
                        <div class="col-auto">
                            <div class="rounded-3 d-flex align-items-center justify-content-center fw-bold fs-4 text-secondary"
                                 style="width: 84px; height: 84px; background: linear-gradient(135deg, #e7efe9, #f5efe6);">
                                {{ mb_substr($item->user->fio, 0, 2) }}
                            </div>
                        </div>
                        <div class="col">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <h6 class="fw-bold mb-0">{{ $item->service->title ?? 'Услуга' }}</h6>
                                <span class="text-warning small fw-semibold">★ {{ $avgRating > 0 ? $avgRating : 'Новый' }}</span>
                            </div>
                            <div class="small text-muted mb-2">
                                {{ $profile->org_name ?: $item->user->fio }} · {{ $profile->city ?? '' }}
                            </div>
                            <p class="small text-muted mb-2">{{ \Illuminate\Support\Str::limit($item->description, 140) }}</p>
                            <div class="d-flex flex-wrap gap-1 mb-2">
                                @if($item->service && $item->service->subcategory && $item->service->subcategory->category)
                                    <span class="badge bg-light text-secondary fw-normal">{{ $item->service->subcategory->category->title }}</span>
                                @endif
                                @if($item->service && $item->service->subcategory)
                                    <span class="badge bg-light text-secondary fw-normal">{{ $item->service->subcategory->title }}</span>
                                @endif
                            </div>
                            <div class="small">
                                Стоимость услуг от <strong>{{ number_format($item->min_price, 0, '.', ' ') }} ₽</strong> / {{ $item->unit }}
                            </div>
                        </div>
                        <div class="col-md-auto text-md-end">
                            <a href="{{ route('executors.show', $item->user_id) }}" class="btn btn-brand btn-sm px-4">Профиль</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card border-0 shadow-sm rounded-4 p-4 text-center text-muted">
                    По выбранным фильтрам предложений не найдено.
                </div>
            @endforelse

            <div class="mt-3">
                {{ $services->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
