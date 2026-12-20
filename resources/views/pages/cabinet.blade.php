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
            {{-- Профиль исполнителя --}}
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
                            <label class="form-label small fw-semibold">Фото профиля {{ $profile ? '(если хотите заменить)' : '*' }}</label>
                            <input type="file" name="avatar" class="form-control form-control-sm" {{ $profile ? '' : 'required' }}>
                        </div>
                        <button type="submit" class="btn btn-brand w-100">Сохранить и отправить на модерацию</button>
                    </form>
                </div>
            </div>

            {{-- Услуги исполнителя --}}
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
                                <input type="number" name="min_price" class="form-control" required>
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
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom small gap-2">
                            <div>
                                <div class="fw-bold">{{ $ms->service->title ?? 'Услуга' }}</div>
                                <div class="text-muted">от {{ number_format($ms->min_price, 0, '.', ' ') }} ₽ / {{ $ms->unit }}</div>
                            </div>
                            <form action="{{ route('cabinet.services.destroy', $ms->id) }}" method="POST" onsubmit="return confirm('Удалить услугу?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Удалить</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Вы пока не добавили ни одной услуги.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-3">Мои данные</h5>
            <p class="mb-1 small"><strong>ФИО:</strong> {{ auth()->user()->fio }}</p>
            <p class="mb-1 small"><strong>Логин:</strong> {{ auth()->user()->login }}</p>
            <p class="mb-1 small"><strong>Телефон:</strong> {{ auth()->user()->phone }}</p>
            <p class="mb-0 small"><strong>Email:</strong> {{ auth()->user()->email }}</p>
        </div>
    @endif
</div>
@endsection
