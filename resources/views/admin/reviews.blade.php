@extends('layout.app')
@section('title', 'Управление отзывами — Админ-панель')
@section('content')
<div class="container">
    <h3 class="fw-bold mb-1">Управление отзывами</h3>
    <p class="text-muted small mb-3">Просмотр, скрытие с указанием причины и восстановление отзывов</p>
    @include('admin.nav')

    <div class="card border-0 shadow-sm rounded-4 p-3 mb-4">
        <form action="{{ route('admin.reviews') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small text-muted fw-semibold">Оценка</label>
                <select name="rating" class="form-select form-select-sm">
                    <option value="">Любая</option>
                    @for($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}" {{ request('rating') == $i ? 'selected' : '' }}>{{ $i }} ★</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted fw-semibold">Исполнитель</label>
                <select name="executor_id" class="form-select form-select-sm">
                    <option value="">Все исполнители</option>
                    @foreach($executors as $exec)
                        <option value="{{ $exec->id }}" {{ request('executor_id') == $exec->id ? 'selected' : '' }}>{{ $exec->fio }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted fw-semibold">Дата</label>
                <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
            </div>
            <div class="col-md-auto">
                <button type="submit" class="btn btn-brand btn-sm px-3">Фильтр</button>
                <a href="{{ route('admin.reviews') }}" class="btn btn-outline-secondary btn-sm">Сброс</a>
            </div>
        </form>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4">
        @forelse($reviews as $rev)
            <div class="py-3 border-bottom">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                    <div>
                        <div class="fw-bold small">
                            <span class="text-warning">{{ str_repeat('★', $rev->rating) }}</span>
                            · Исполнитель: {{ $rev->executor->fio ?? '—' }}
                            · Заказчик: {{ $rev->customer->fio ?? '—' }}
                            @if($rev->is_hidden)
                                <span class="badge bg-danger ms-1">Скрыт</span>
                            @endif
                        </div>
                        <div class="small mt-1">{{ $rev->comment ?: 'Без текста' }}</div>
                        <div class="small text-muted">{{ $rev->created_at->format('d.m.Y H:i') }}</div>
                        @if($rev->is_hidden && $rev->hide_reason)
                            <div class="small text-danger mt-1">Причина скрытия: {{ $rev->hide_reason }}</div>
                        @endif
                    </div>
                    <div class="flex-shrink-0">
                        <form action="{{ route('admin.reviews.toggle', $rev->id) }}" method="POST" class="d-flex gap-1">
                            @csrf
                            @if(!$rev->is_hidden)
                                <input type="text" name="hide_reason" class="form-control form-control-sm" placeholder="Причина скрытия" style="width: 170px;" required>
                                <button type="submit" class="btn btn-outline-danger btn-sm">Скрыть</button>
                            @else
                                <button type="submit" class="btn btn-outline-success btn-sm">Восстановить</button>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted small mb-0">Отзывов пока нет.</p>
        @endforelse
        <div class="mt-3">{{ $reviews->links() }}</div>
    </div>
</div>
@endsection
