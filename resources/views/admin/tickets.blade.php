@extends('layout.app')
@section('title', 'Обращения и жалобы — Админ-панель')
@section('content')
<div class="container">
    <h3 class="fw-bold mb-1">Обращения и жалобы</h3>
    <p class="text-muted small mb-3">Рассмотрение обращений пользователей и смена статусов</p>
    @include('admin.nav')

    <div class="card border-0 shadow-sm rounded-4 p-3 mb-4">
        <form action="{{ route('admin.tickets') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small text-muted fw-semibold">Статус</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Все статусы</option>
                    <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>Новое (new)</option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>В обработке (in_progress)</option>
                    <option value="waiting_user" {{ request('status') == 'waiting_user' ? 'selected' : '' }}>Ожидает пользователя (waiting_user)</option>
                    <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Решено (resolved)</option>
                    <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Закрыто (closed)</option>
                </select>
            </div>
            <div class="col-md-auto">
                <button type="submit" class="btn btn-brand btn-sm px-3">Фильтр</button>
                <a href="{{ route('admin.tickets') }}" class="btn btn-outline-secondary btn-sm">Сброс</a>
            </div>
        </form>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4">
        @forelse($tickets as $t)
            <div class="py-3 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <div>
                    <a href="{{ route('tickets.show', $t->id) }}" class="fw-bold text-decoration-none text-dark">{{ $t->subject }}</a>
                    <div class="small text-muted">{{ $t->user->fio ?? '—' }} · {{ $t->created_at->format('d.m.Y H:i') }}</div>
                    <div class="small">{{ \Illuminate\Support\Str::limit($t->description, 100) }}</div>
                </div>
                <div class="d-flex gap-2 align-items-center flex-shrink-0">
                    <form action="{{ route('admin.tickets.status', $t->id) }}" method="POST" class="d-flex gap-1">
                        @csrf
                        <select name="status" class="form-select form-select-sm">
                            <option value="new" {{ $t->status == 'new' ? 'selected' : '' }}>new</option>
                            <option value="in_progress" {{ $t->status == 'in_progress' ? 'selected' : '' }}>in_progress</option>
                            <option value="waiting_user" {{ $t->status == 'waiting_user' ? 'selected' : '' }}>waiting_user</option>
                            <option value="resolved" {{ $t->status == 'resolved' ? 'selected' : '' }}>resolved</option>
                            <option value="closed" {{ $t->status == 'closed' ? 'selected' : '' }}>closed</option>
                        </select>
                        <button type="submit" class="btn btn-outline-secondary btn-sm">Ок</button>
                    </form>
                    <a href="{{ route('tickets.show', $t->id) }}" class="btn btn-brand btn-sm">Чат</a>
                </div>
            </div>
        @empty
            <p class="text-muted small mb-0">Обращений пока нет.</p>
        @endforelse
        <div class="mt-3">{{ $tickets->links() }}</div>
    </div>
</div>
@endsection
