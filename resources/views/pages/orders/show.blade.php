@extends('layout.app')
@section('title', $order->title . ' — МастерДом')
@section('content')
<div class="container">
    <div class="small text-muted mb-2">
        <a href="{{ route('cabinet') }}" class="text-decoration-none text-muted">Личный кабинет</a> / Заявка #{{ $order->id }}
    </div>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
        <div>
            <div class="text-uppercase small fw-bold text-brand">ЗАЯВКА № {{ $order->id }}</div>
            <h2 class="fw-bold mb-1">{{ $order->title }}</h2>
            <div class="small text-muted">{{ $order->city }} · {{ $order->address }} · Создана {{ $order->created_at->format('d.m.Y') }}</div>
        </div>
        <span class="badge rounded-pill px-3 py-2" style="background-color: #e6f4ee; color: #108a65;">
            {{ $order->status }} · {{ $order->proposals->count() }} предложений
        </span>
    </div>

    @if(session('success'))
        <div class="alert alert-success py-2 small rounded-3">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger py-2 small rounded-3">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger py-2 small rounded-3">{{ $errors->first() }}</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="fw-bold mb-0">Описание заявки</h5>
                    <span class="badge bg-light text-dark border">Бюджет {{ number_format($order->budget_min, 0, '.', ' ') }}–{{ number_format($order->budget_max, 0, '.', ' ') }} ₽</span>
                </div>
                <p class="text-muted small mb-3">{{ $order->description }}</p>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="badge bg-light text-secondary fw-normal">{{ $order->category->title ?? '—' }}</span>
                    <span class="badge bg-light text-secondary fw-normal">{{ $order->subcategory->title ?? '—' }}</span>
                </div>
                @if($order->images->count() > 0)
                    <div class="row g-2">
                        @foreach($order->images as $img)
                            <div class="col-4 col-md-3">
                                <img src="{{ asset($img->image_path) }}" class="img-fluid rounded-3 border" style="height: 90px; width: 100%; object-fit: cover;" alt="Фото">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            @if(in_array($order->status, ['Открыта', 'Выбор исполнителя']))
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-3">Предложения исполнителей</h5>
                    @if(auth()->user()->role == 1)
                        @php $myProp = $order->proposals->where('executor_id', auth()->id())->where('status', 'pending')->first(); @endphp
                        @if(!$myProp)
                            <form action="{{ route('proposals.store', $order->id) }}" method="POST" class="p-3 bg-light rounded-3 mb-3">
                                @csrf
                                <div class="fw-semibold small mb-2">Отправить своё предложение</div>
                                <div class="row g-2">
                                    <div class="col-md-4"><input type="number" name="price" class="form-control form-control-sm" placeholder="Цена, ₽" required></div>
                                    <div class="col-md-4"><input type="text" name="estimated_terms" class="form-control form-control-sm" placeholder="Срок (напр. 7 дней)" required></div>
                                    <div class="col-md-4"><input type="text" name="comment" class="form-control form-control-sm" placeholder="Комментарий"></div>
                                    <div class="col-12"><textarea name="description" rows="2" class="form-control form-control-sm" placeholder="Описание предлагаемых работ *" required></textarea></div>
                                    <div class="col-12 text-end"><button type="submit" class="btn btn-brand btn-sm px-3">Отправить</button></div>
                                </div>
                            </form>
                        @else
                            <div class="p-3 bg-light rounded-3 mb-3 small">
                                <div class="fw-bold mb-1">Ваше активное предложение ({{ number_format($myProp->price, 0, '.', ' ') }} ₽ · {{ $myProp->estimated_terms }})</div>
                                <form action="{{ route('proposals.update', $myProp->id) }}" method="POST" class="row g-2 mb-2">
                                    @csrf
                                    <div class="col-md-4"><input type="number" name="price" class="form-control form-control-sm" value="{{ $myProp->price }}" required></div>
                                    <div class="col-md-4"><input type="text" name="estimated_terms" class="form-control form-control-sm" value="{{ $myProp->estimated_terms }}" required></div>
                                    <div class="col-md-4"><input type="text" name="comment" class="form-control form-control-sm" value="{{ $myProp->comment }}" placeholder="Комментарий"></div>
                                    <div class="col-12"><textarea name="description" rows="2" class="form-control form-control-sm" required>{{ $myProp->description }}</textarea></div>
                                    <div class="col-12 d-flex justify-content-end gap-2">
                                        <button type="submit" class="btn btn-outline-secondary btn-sm">Обновить</button>
                                    </div>
                                </form>
                                <form action="{{ route('proposals.withdraw', $myProp->id) }}" method="POST" class="text-end">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Отозвать предложение</button>
                                </form>
                            </div>
                        @endif
                    @endif

                    @forelse($order->proposals as $prop)
                        <div class="p-3 border rounded-3 mb-2">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <div class="fw-bold">
                                        {{ $prop->executor->fio ?? 'Мастер' }}
                                        <span class="badge bg-light text-dark border ms-1">{{ $prop->status }}</span>
                                    </div>
                                    <div class="small text-muted">Срок: {{ $prop->estimated_terms }} · {{ $prop->created_at->format('d.m.Y H:i') }}</div>
                                    <div class="small mt-1">{{ $prop->description }}</div>
                                    @if($prop->comment)
                                        <div class="small text-muted mt-1">Комментарий: {{ $prop->comment }}</div>
                                    @endif
                                </div>
                                <div class="text-end flex-shrink-0">
                                    <div class="fw-bold fs-5 mb-2">{{ number_format($prop->price, 0, '.', ' ') }} ₽</div>
                                    @if(auth()->id() == $order->customer_id && $prop->status == 'pending')
                                        <form action="{{ route('proposals.accept', $prop->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-brand btn-sm px-3">Выбрать</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Предложений пока нет.</p>
                    @endforelse
                </div>
            @endif

            @if(in_array($order->status, ['В работе', 'На проверке', 'Завершена']))
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Этапы выполнения заказа</h5>
                        @if($acceptedProposal)
                            <span class="small text-muted">Сумма заказа: <strong>{{ number_format($acceptedProposal->price, 0, '.', ' ') }} ₽</strong></span>
                        @endif
                    </div>

                    @if(auth()->id() == $order->executor_id && $order->status == 'В работе')
                        <form action="{{ route('stages.store', $order->id) }}" method="POST" class="p-3 bg-light rounded-3 mb-3">
                            @csrf
                            <div class="fw-semibold small mb-2">Добавить этап работ</div>
                            <div class="row g-2">
                                <div class="col-md-5"><input type="text" name="title" class="form-control form-control-sm" placeholder="Название этапа *" required></div>
                                <div class="col-md-3"><input type="number" name="price" class="form-control form-control-sm" placeholder="Стоимость, ₽ *" required></div>
                                <div class="col-md-4"><input type="date" name="planned_end_date" class="form-control form-control-sm" required></div>
                                <div class="col-12"><textarea name="description" rows="2" class="form-control form-control-sm" placeholder="Описание этапа *" required></textarea></div>
                                <div class="col-12 text-end"><button type="submit" class="btn btn-brand btn-sm px-3">Добавить этап</button></div>
                            </div>
                        </form>
                    @endif

                    @forelse($order->stages as $stage)
                        @php
                            $stageStatusLabels = [
                                'planned' => 'Запланирован',
                                'in_progress' => 'В работе',
                                'on_review' => 'На проверке',
                                'completed' => 'Выполнен',
                                'revision' => 'На доработке',
                            ];
                        @endphp
                        <div class="p-3 border rounded-3 mb-2">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <div class="fw-bold">{{ $stage->title }} <span class="badge bg-light text-dark border ms-1">{{ $stageStatusLabels[$stage->status] ?? $stage->status }}</span></div>
                                    <div class="small text-muted">Стоимость: {{ number_format($stage->price, 0, '.', ' ') }} ₽ · План до: {{ $stage->planned_end_date }} @if($stage->actual_end_date) · Факт: {{ $stage->actual_end_date }} @endif</div>
                                    <div class="small mt-1">{{ $stage->description }}</div>
                                    @if($stage->revision_reason)
                                        <div class="small text-danger mt-1">На доработку: {{ $stage->revision_reason }}</div>
                                    @endif
                                    @if($stage->images->count() > 0)
                                        <div class="d-flex flex-wrap gap-2 mt-2">
                                            @foreach($stage->images as $simg)
                                                <img src="{{ asset($simg->image_path) }}" class="rounded-2 border" style="width: 72px; height: 72px; object-fit: cover;" alt="Результат">
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>

                            @if(auth()->id() == $order->executor_id && $order->status == 'В работе' && in_array($stage->status, ['planned', 'in_progress', 'revision']))
                                <div class="mt-2 pt-2 border-top d-flex flex-wrap gap-2 align-items-center">
                                    @if($stage->status == 'planned')
                                        <form action="{{ route('stages.start', $stage->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-primary btn-sm">Взять в работу</button>
                                        </form>
                                    @endif
                                    <form action="{{ route('stages.updateDates', $stage->id) }}" method="POST" class="d-flex gap-1 align-items-center">
                                        @csrf
                                        <input type="date" name="planned_end_date" class="form-control form-control-sm" value="{{ $stage->planned_end_date }}" required>
                                        <button type="submit" class="btn btn-outline-secondary btn-sm text-nowrap">Изменить срок</button>
                                    </form>
                                    <form action="{{ route('stages.submit', $stage->id) }}" method="POST" enctype="multipart/form-data" class="d-flex flex-wrap gap-2 align-items-center">
                                        @csrf
                                        <input type="file" name="images[]" class="form-control form-control-sm" style="max-width: 240px;" multiple>
                                        <button type="submit" class="btn btn-brand btn-sm">Отправить этап на проверку</button>
                                    </form>
                                </div>
                            @endif

                            @if(auth()->id() == $order->customer_id && $stage->status == 'on_review')
                                <div class="mt-2 pt-2 border-top d-flex flex-wrap gap-2 align-items-center">
                                    <form action="{{ route('stages.approve', $stage->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-brand btn-sm">Подтвердить этап</button>
                                    </form>
                                    <form action="{{ route('stages.reject', $stage->id) }}" method="POST" class="d-flex gap-1">
                                        @csrf
                                        <input type="text" name="revision_reason" class="form-control form-control-sm" placeholder="Причина возврата" style="width: 180px;" required>
                                        <button type="submit" class="btn btn-outline-danger btn-sm">На доработку</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Этапы пока не добавлены.</p>
                    @endforelse

                    @if(auth()->id() == $order->executor_id && $order->status == 'В работе')
                        <form action="{{ route('orders.sendToReview', $order->id) }}" method="POST" class="mt-3 text-end">
                            @csrf
                            <button type="submit" class="btn btn-brand">Отправить весь заказ на итоговую проверку</button>
                        </form>
                    @endif

                    @if(auth()->id() == $order->customer_id && $order->status == 'На проверке')
                        <div class="mt-3 p-3 bg-light rounded-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <form action="{{ route('orders.complete', $order->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-brand">Подтвердить завершение заказа</button>
                            </form>
                            <form action="{{ route('orders.complete', $order->id) }}" method="POST" class="d-flex gap-1">
                                @csrf
                                <input type="hidden" name="action" value="revision">
                                <input type="text" name="reason" class="form-control form-control-sm" placeholder="Причина доработки" required>
                                <button type="submit" class="btn btn-outline-danger btn-sm">Вернуть на доработку</button>
                            </form>
                        </div>
                    @endif
                </div>
            @endif

            @if($order->status == 'Завершена')
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold mb-3">Отзыв о работе</h5>
                    @if($order->review)
                        <div class="text-warning mb-1">{{ str_repeat('★', $order->review->rating) }}</div>
                        <p class="small mb-0">{{ $order->review->comment ?: 'Без комментария' }}</p>
                    @elseif(auth()->id() == $order->customer_id)
                        <form action="{{ route('reviews.store', $order->id) }}" method="POST">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Оценка (1–5) *</label>
                                <select name="rating" class="form-select form-select-sm" style="max-width: 140px;" required>
                                    <option value="5">5 ★</option>
                                    <option value="4">4 ★</option>
                                    <option value="3">3 ★</option>
                                    <option value="2">2 ★</option>
                                    <option value="1">1 ★</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Комментарий</label>
                                <textarea name="comment" rows="3" class="form-control form-control-sm"></textarea>
                            </div>
                            <button type="submit" class="btn btn-brand btn-sm px-4">Оставить отзыв</button>
                        </form>
                    @else
                        <p class="text-muted small mb-0">Заказчик ещё не оставил отзыв.</p>
                    @endif
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <div class="text-uppercase small fw-bold text-brand mb-1">Сводка заявки</div>
                <h6 class="fw-bold mb-3">{{ $order->title }}</h6>
                <div class="d-flex justify-content-between small py-1 border-bottom">
                    <span class="text-muted">Заказчик</span><strong>{{ $order->customer->fio ?? '—' }}</strong>
                </div>
                <div class="d-flex justify-content-between small py-1 border-bottom">
                    <span class="text-muted">Исполнитель</span><strong>{{ $order->executor->fio ?? 'Не выбран' }}</strong>
                </div>
                <div class="d-flex justify-content-between small py-1 border-bottom">
                    <span class="text-muted">Сроки</span><strong>{{ $order->start_date }} — {{ $order->end_date }}</strong>
                </div>
                <div class="d-flex justify-content-between small py-1 border-bottom">
                    <span class="text-muted">Статус</span><strong>{{ $order->status }}</strong>
                </div>
                @if(auth()->id() == $order->customer_id && in_array($order->status, ['Открыта', 'Выбор исполнителя']))
                    <button type="button" class="btn btn-outline-secondary btn-sm w-100 mt-3" data-bs-toggle="collapse" data-bs-target="#editMyOrder">Редактировать заявку</button>
                    <div class="collapse mt-2" id="editMyOrder">
                        <form action="{{ route('orders.update', $order->id) }}" method="POST" class="p-2 bg-light rounded-3">
                            @csrf
                            @method('PUT')
                            <input type="text" name="title" class="form-control form-control-sm mb-2" value="{{ $order->title }}" required>
                            <input type="text" name="city" class="form-control form-control-sm mb-2" value="{{ $order->city }}" required>
                            <input type="text" name="address" class="form-control form-control-sm mb-2" value="{{ $order->address }}" required>
                            <div class="row g-1 mb-2">
                                <div class="col-6"><input type="number" name="budget_min" class="form-control form-control-sm" value="{{ $order->budget_min }}" required></div>
                                <div class="col-6"><input type="number" name="budget_max" class="form-control form-control-sm" value="{{ $order->budget_max }}" required></div>
                            </div>
                            <textarea name="description" rows="2" class="form-control form-control-sm mb-2" required>{{ $order->description }}</textarea>
                            <button type="submit" class="btn btn-brand btn-sm w-100">Сохранить</button>
                        </form>
                    </div>
                    <form action="{{ route('orders.cancel', $order->id) }}" method="POST" class="mt-2" onsubmit="return confirm('Отменить заявку?')">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">Отменить заявку</button>
                    </form>
                @endif
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h6 class="fw-bold mb-3">История статусов</h6>
                @forelse($order->histories as $h)
                    <div class="small py-2 border-bottom">
                        <div class="fw-semibold">{{ $h->new_status }}</div>
                        <div class="text-muted">{{ $h->comment }} · {{ $h->created_at->format('d.m.Y H:i') }}</div>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Записей пока нет.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
