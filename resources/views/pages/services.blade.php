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
        @if(auth()->check() && auth()->user()->role == 0)
            <button type="button" class="btn btn-brand px-4" data-bs-toggle="modal" data-bs-target="#exampleModal">
                + Создать заявку
            </button>
        @elseif(!auth()->check())
            <a href="{{ route('registration') }}" class="btn btn-brand px-4">+ Создать заявку</a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success py-2 small rounded-3">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger py-2 small rounded-3">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger py-2 small rounded-3">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="exampleModalLabel">Новая заявка</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if($errors->any())
                        <div class="alert alert-danger py-2 small rounded-3">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('order.create') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">НАЗВАНИЕ ЗАЯВКИ *</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="Например, косметический ремонт кухни" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">КАТЕГОРИЯ УСЛУГ *</label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">Выберите категорию</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">ПОДКАТЕГОРИЯ *</label>
                                <select name="subcategory_id" class="form-select" required>
                                    <option value="">Выберите подкатегорию</option>
                                    @foreach($subcategories as $sub)
                                        <option value="{{ $sub->id }}" {{ old('subcategory_id') == $sub->id ? 'selected' : '' }}>
                                            {{ $sub->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">ОПИСАНИЕ РАБОТ *</label>
                            <textarea name="description" rows="4" class="form-control" placeholder="Опишите, какие работы необходимо выполнить, площадь и пожелания..." required>{{ old('description') }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">ГОРОД *</label>
                                <input type="text" name="city" class="form-control" value="{{ old('city') }}" placeholder="Введите город" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">АДРЕС ОБЪЕКТА *</label>
                                <input type="text" name="address" class="form-control" value="{{ old('address') }}" placeholder="Улица, дом, квартира" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">ЖЕЛАЕМАЯ ДАТА НАЧАЛА *</label>
                                <input type="date" name="start_date" id="orderStartDate" class="form-control" value="{{ old('start_date') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">ПЛАНИРУЕМАЯ ДАТА ЗАВЕРШЕНИЯ *</label>
                                <input type="date" name="end_date" id="orderEndDate" class="form-control" value="{{ old('end_date') }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">МИНИМАЛЬНЫЙ БЮДЖЕТ, ₽ *</label>
                                <input type="number" name="budget_min" id="orderBudgetMin" min="0" class="form-control" value="{{ old('budget_min') }}" placeholder="Например, 30000" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">МАКСИМАЛЬНЫЙ БЮДЖЕТ, ₽ *</label>
                                <input type="number" name="budget_max" id="orderBudgetMax" min="0" class="form-control" value="{{ old('budget_max') }}" placeholder="Например, 50000" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">ФОТОГРАФИИ ОБЪЕКТА (JPG, PNG, WEBP до 5 МБ)</label>
                            <input type="file" name="images[]" class="form-control" multiple>
                        </div>

                        <button type="submit" class="btn btn-brand w-100 py-2">Опубликовать заявку →</button>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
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
                                <h6 class="fw-bold mb-0">
                                    <a href="{{ route('services.show', $item->service_id) }}" class="text-decoration-none text-dark">{{ $item->service->title ?? 'Услуга' }}</a>
                                </h6>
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
<script>
    const orderStartDate = document.getElementById('orderStartDate');
    const orderEndDate = document.getElementById('orderEndDate');
    const orderBudgetMin = document.getElementById('orderBudgetMin');
    const orderBudgetMax = document.getElementById('orderBudgetMax');

    if (orderStartDate && orderEndDate) {
        const syncDates = () => {
            if (orderStartDate.value) {
                orderEndDate.min = orderStartDate.value;
            }
        };
        orderStartDate.addEventListener('change', syncDates);
        syncDates();
    }

    if (orderBudgetMin && orderBudgetMax) {
        const syncBudgets = () => {
            if (orderBudgetMin.value !== '') {
                orderBudgetMax.min = orderBudgetMin.value;
            }
        };
        orderBudgetMin.addEventListener('input', syncBudgets);
        syncBudgets();
    }

    @if($errors->any())
        document.addEventListener('DOMContentLoaded', () => {
            const modalEl = document.getElementById('exampleModal');
            if (modalEl && typeof bootstrap !== 'undefined') {
                new bootstrap.Modal(modalEl).show();
            }
        });
    @endif
</script>
@endsection
