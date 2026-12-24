@extends('layout.app')
@section('title', 'Личный кабинет — МастерДом')
@section('content')
<div class="container">
    <h3 class="fw-bold mb-1">Личный кабинет</h3>
    <p class="text-muted small mb-4">{{ auth()->user()->fio }} · {{ auth()->user()->role == 2 ? 'Администратор' : (auth()->user()->role == 1 ? 'Исполнитель' : 'Заказчик') }}</p>

    @if(auth()->user()->is_blocked)
        <div class="alert alert-danger rounded-4">Ваш аккаунт заблокирован администратором. Выполнение действий ограничено.</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success py-2 small rounded-3">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger py-2 small rounded-3">{{ $errors->first() }}</div>
    @endif

    @if(auth()->user()->role == 1)
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Профиль исполнителя</h5>
                        @if($profile)
                            <span class="badge bg-light text-dark border">{{ $profile->moderation_status }}</span>
                        @else
                            <span class="badge bg-warning text-dark">Не заполнен</span>
                        @endif
                    </div>
                    @if($profile && $profile->moderation_status == 'rejected' && $profile->rejection_reason)
                        <div class="alert alert-warning py-2 small rounded-3">
                            Причина отклонения: {{ $profile->rejection_reason }}. Исправьте данные и отправьте повторно.
                        </div>
                    @endif
                    <form action="{{ route('cabinet.profile.save') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Основная категория *</label>
                            <select name="category_id" class="form-select" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ ($profile->category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label class="form-label small fw-semibold">Организация (необязательно)</label>
                                <input type="text" name="org_name" class="form-control" value="{{ old('org_name', $profile->org_name ?? '') }}">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label small fw-semibold">Город *</label>
                                <input type="text" name="city" class="form-control" value="{{ old('city', $profile->city ?? '') }}" required>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Контакты для связи *</label>
                            <input type="text" name="contacts" class="form-control" value="{{ old('contacts', $profile->contacts ?? auth()->user()->phone) }}" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Описание деятельности *</label>
                            <textarea name="description" rows="3" class="form-control" required>{{ old('description', $profile->description ?? '') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Фото профиля {{ ($profile && $profile->avatar_path) ? '(если хотите заменить)' : '*' }}</label>
                            <input type="file" name="avatar" class="form-control form-control-sm" {{ ($profile && $profile->avatar_path) ? '' : 'required' }}>
                        </div>
                        <button type="submit" class="btn btn-brand w-100">Сохранить и отправить на модерацию</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-3">Добавить услугу из справочника</h5>
                    <form action="{{ route('cabinet.services.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Вид услуги *</label>
                            <select name="service_id" class="form-select" required>
                                @foreach($services as $srv)
                                    <option value="{{ $srv->id }}">{{ $srv->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label class="form-label small fw-semibold">Минимальная цена, ₽ *</label>
                                <input type="number" name="min_price" min="0" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label small fw-semibold">Единица измерения *</label>
                                <input type="text" name="unit" class="form-control" placeholder="м², час, услуга" required>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Подробное описание *</label>
                            <textarea name="description" rows="2" class="form-control" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Фотография работы *</label>
                            <input type="file" name="image" class="form-control form-control-sm" required>
                        </div>
                        <button type="submit" class="btn btn-brand w-100">Добавить услугу</button>
                    </form>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold mb-3">Мои услуги ({{ $myServices->count() }})</h5>
                    @forelse($myServices as $ms)
                        <div class="py-2 border-bottom small">
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <div>
                                    <div class="fw-bold">{{ $ms->service->title ?? 'Услуга' }}</div>
                                    <div class="text-muted">от {{ number_format($ms->min_price, 0, '.', ' ') }} ₽ / {{ $ms->unit }}</div>
                                </div>
                                <div class="d-flex gap-1 flex-shrink-0">
                                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="collapse" data-bs-target="#editMySrv{{ $ms->id }}">Изменить</button>
                                    <form action="{{ route('cabinet.services.destroy', $ms->id) }}" method="POST" onsubmit="return confirm('Удалить услугу?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Удалить</button>
                                    </form>
                                </div>
                            </div>
                            <div class="collapse mt-2" id="editMySrv{{ $ms->id }}">
                                <form action="{{ route('cabinet.services.update', $ms->id) }}" method="POST" enctype="multipart/form-data" class="p-2 bg-light rounded-3">
                                    @csrf
                                    @method('PUT')
                                    <div class="row g-2">
                                        <div class="col-12">
                                            <select name="service_id" class="form-select form-select-sm" required>
                                                @foreach($services as $srv)
                                                    <option value="{{ $srv->id }}" {{ $ms->service_id == $srv->id ? 'selected' : '' }}>{{ $srv->title }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <input type="number" name="min_price" class="form-control form-control-sm" value="{{ $ms->min_price }}" required>
                                        </div>
                                        <div class="col-6">
                                            <input type="text" name="unit" class="form-control form-control-sm" value="{{ $ms->unit }}" required>
                                        </div>
                                        <div class="col-12">
                                            <textarea name="description" rows="2" class="form-control form-control-sm" required>{{ $ms->description }}</textarea>
                                        </div>
                                        <div class="col-8">
                                            <input type="file" name="image" class="form-control form-control-sm">
                                        </div>
                                        <div class="col-4">
                                            <button type="submit" class="btn btn-brand btn-sm w-100">Сохранить</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Вы пока не добавили ни одной услуги.</p>
                    @endforelse
                </div>
            </div>

            @if($profile)
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 p-4">
                        <h5 class="fw-bold mb-3">Портфолио работ</h5>
                        <form action="{{ route('cabinet.portfolio.store') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-wrap gap-2 mb-3">
                            @csrf
                            <input type="file" name="image" class="form-control form-control-sm" style="max-width: 280px;" required>
                            <button type="submit" class="btn btn-brand btn-sm">Загрузить фото</button>
                        </form>
                        <div class="row g-2">
                            @forelse($profile->portfolioImages as $pimg)
                                <div class="col-6 col-md-3">
                                    <div class="border rounded-3 p-1 text-center">
                                        <img src="{{ asset($pimg->image_path) }}" class="img-fluid rounded-2 mb-1" style="height: 110px; width: 100%; object-fit: cover;" alt="Работа">
                                        <form action="{{ route('cabinet.portfolio.destroy', $pimg->id) }}" method="POST" onsubmit="return confirm('Удалить фото?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm w-100 py-0">Удалить</button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted small mb-0">Фотографий в портфолио пока нет.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            @endif

            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-3">Мои заказы в работе ({{ $executorOrders->count() }})</h5>
                    @forelse($executorOrders as $ord)
                        <div class="py-2 border-bottom small d-flex justify-content-between align-items-center gap-2">
                            <div>
                                <div class="fw-bold">#{{ $ord->id }} · {{ $ord->title }} <span class="badge bg-light text-dark border">{{ $ord->status }}</span></div>
                                <div class="text-muted">Заказчик: {{ $ord->customer->fio ?? '—' }} · {{ $ord->city }} ({{ $ord->address }}) · {{ $ord->start_date }} — {{ $ord->end_date }}</div>
                            </div>
                            <a href="{{ route('orders.show', $ord->id) }}" class="btn btn-brand btn-sm flex-shrink-0">Открыть</a>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Вы пока не выбраны ни в одном заказе.</p>
                    @endforelse
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold mb-3">Открытые заявки заказчиков ({{ $openOrders->count() }})</h5>
                    <form action="{{ route('cabinet') }}" method="GET" class="row g-2 align-items-end mb-3 p-3 bg-light rounded-3">
                        <div class="col-md-2">
                            <label class="form-label small text-muted mb-1">Категория</label>
                            <select name="order_category_id" class="form-select form-select-sm">
                                <option value="">Все</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ request('order_category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small text-muted mb-1">Подкатегория</label>
                            <select name="order_subcategory_id" class="form-select form-select-sm">
                                <option value="">Все</option>
                                @foreach($subcategories as $sub)
                                    <option value="{{ $sub->id }}" {{ request('order_subcategory_id') == $sub->id ? 'selected' : '' }}>{{ $sub->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small text-muted mb-1">Город</label>
                            <input type="text" name="order_city" class="form-control form-control-sm" value="{{ request('order_city') }}" placeholder="Город">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small text-muted mb-1">Бюджет от/до</label>
                            <div class="d-flex gap-1">
                                <input type="number" name="order_budget_min" class="form-control form-control-sm" value="{{ request('order_budget_min') }}" placeholder="От">
                                <input type="number" name="order_budget_max" class="form-control form-control-sm" value="{{ request('order_budget_max') }}" placeholder="До">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small text-muted mb-1">Дата</label>
                            <input type="date" name="order_date" class="form-control form-control-sm" value="{{ request('order_date') }}">
                        </div>
                        <div class="col-md-2 d-flex gap-1">
                            <button type="submit" class="btn btn-brand btn-sm w-100">Найти</button>
                            <a href="{{ route('cabinet') }}" class="btn btn-outline-secondary btn-sm">Сброс</a>
                        </div>
                    </form>
                    @forelse($openOrders as $ord)
                        <div class="py-3 border-bottom">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <div class="fw-bold">#{{ $ord->id }} · {{ $ord->title }} <span class="badge bg-light text-dark border">{{ $ord->status }}</span></div>
                                    <div class="small text-muted">{{ $ord->category->title ?? '—' }} / {{ $ord->subcategory->title ?? '—' }} · {{ $ord->city }} · Бюджет: {{ number_format($ord->budget_min, 0, '.', ' ') }}–{{ number_format($ord->budget_max, 0, '.', ' ') }} ₽</div>
                                    <div class="small mt-1">{{ $ord->description }}</div>
                                </div>
                                <div class="d-flex gap-1 flex-shrink-0">
                                    <a href="{{ route('orders.show', $ord->id) }}" class="btn btn-outline-secondary btn-sm">Открыть</a>
                                    <button type="button" class="btn btn-brand btn-sm" data-bs-toggle="collapse" data-bs-target="#propForm{{ $ord->id }}">Откликнуться</button>
                                </div>
                            </div>
                            <div class="collapse mt-2" id="propForm{{ $ord->id }}">
                                <form action="{{ route('proposals.store', $ord->id) }}" method="POST" class="p-3 bg-light rounded-3">
                                    @csrf
                                    <div class="row g-2">
                                        <div class="col-md-4">
                                            <input type="number" name="price" class="form-control form-control-sm" placeholder="Ваша цена, ₽" required>
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" name="estimated_terms" class="form-control form-control-sm" placeholder="Срок (напр. 5 дней)" required>
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" name="comment" class="form-control form-control-sm" placeholder="Комментарий">
                                        </div>
                                        <div class="col-12">
                                            <textarea name="description" rows="2" class="form-control form-control-sm" placeholder="Описание предлагаемых работ *" required></textarea>
                                        </div>
                                        <div class="col-12 text-end">
                                            <button type="submit" class="btn btn-brand btn-sm">Отправить предложение</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Открытых заявок пока нет.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold mb-3">Мои данные</h5>
                    <form action="{{ route('cabinet.user.update') }}" method="POST">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">ФИО</label>
                            <input type="text" name="fio" class="form-control form-control-sm" value="{{ auth()->user()->fio }}" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Телефон</label>
                            <input type="text" name="phone" class="form-control form-control-sm" value="{{ auth()->user()->phone }}" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control form-control-sm" value="{{ auth()->user()->email }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Новый пароль (необязательно)</label>
                            <input type="password" name="password" class="form-control form-control-sm">
                        </div>
                        <button type="submit" class="btn btn-brand btn-sm w-100">Сохранить данные</button>
                    </form>
                </div>
            </div>
            @if(auth()->user()->role == 0)
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 p-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
                            <h5 class="fw-bold mb-0">Мои заявки ({{ $myOrders->count() }})</h5>
                            <form action="{{ route('cabinet') }}" method="GET" class="d-flex gap-2">
                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="">Все статусы</option>
                                    @foreach(['Открыта', 'Выбор исполнителя', 'В работе', 'На проверке', 'Завершена', 'Отменена'] as $st)
                                        <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </div>
                        @forelse($myOrders as $order)
                            <div class="py-3 border-bottom">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div>
                                        <div class="fw-bold">
                                            #{{ $order->id }} · {{ $order->title }}
                                            <span class="badge bg-light text-dark border ms-1">{{ $order->status }}</span>
                                            @if($order->is_blocked)
                                                <span class="badge bg-danger ms-1">Заблокирована</span>
                                            @endif
                                        </div>
                                        <div class="small text-muted mt-1">
                                            {{ $order->category->title ?? '—' }}
                                            · Создана: {{ $order->created_at->format('d.m.Y') }}
                                            · Бюджет: {{ number_format($order->budget_min, 0, '.', ' ') }}–{{ number_format($order->budget_max, 0, '.', ' ') }} ₽
                                            · Предложений: <strong>{{ $order->proposals->count() }}</strong>
                                        </div>
                                        @if($order->proposals->count() > 0)
                                            <div class="mt-2 ps-2 border-start">
                                                @foreach($order->proposals as $prop)
                                                    <div class="d-flex justify-content-between align-items-center py-1 small gap-2">
                                                        <div>
                                                            <strong>{{ $prop->executor->fio ?? 'Мастер' }}</strong> — {{ number_format($prop->price, 0, '.', ' ') }} ₽ ({{ $prop->estimated_terms }})
                                                            <span class="badge bg-light text-dark border">{{ $prop->status }}</span>
                                                            <div class="text-muted">{{ $prop->description }}</div>
                                                        </div>
                                                        @if($prop->status == 'pending' && in_array($order->status, ['Открыта', 'Выбор исполнителя']))
                                                            <form action="{{ route('proposals.accept', $prop->id) }}" method="POST">
                                                                @csrf
                                                                <button type="submit" class="btn btn-brand btn-sm">Выбрать</button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                    <div class="d-flex flex-column gap-1 flex-shrink-0">
                                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline-secondary btn-sm">Открыть</a>
                                        @if(in_array($order->status, ['Открыта', 'Выбор исполнителя']))
                                            <form action="{{ route('orders.cancel', $order->id) }}" method="POST" onsubmit="return confirm('Отменить заявку?')">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-danger btn-sm w-100">Отменить</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted small mb-0">У вас пока нет заявок.</p>
                        @endforelse
                    </div>
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
