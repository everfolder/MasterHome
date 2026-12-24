@extends('layout.app')
@section('title', $ticket->subject . ' — Обращение')
@section('content')
<div class="container">
    <div class="small text-muted mb-3">
        @if(auth()->user()->role == 2)
            <a href="{{ route('admin.tickets') }}" class="text-decoration-none text-muted">Админ-панель / Обращения</a> / #{{ $ticket->id }}
        @else
            <a href="{{ route('tickets.index') }}" class="text-decoration-none text-muted">Мои обращения</a> / #{{ $ticket->id }}
        @endif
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
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
            <div>
                <h4 class="fw-bold mb-1">{{ $ticket->subject }}</h4>
                <div class="small text-muted">Автор: {{ $ticket->user->fio ?? '—' }} · {{ $ticket->created_at->format('d.m.Y H:i') }}</div>
            </div>
            <span class="badge bg-light text-dark border">{{ $ticket->status }}</span>
        </div>
        <p class="mb-0 mt-2">{{ $ticket->description }}</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <h5 class="fw-bold mb-3">Переписка</h5>
        @forelse($ticket->messages as $msg)
            <div class="p-3 rounded-3 mb-2 {{ ($msg->user->role ?? 0) == 2 ? 'bg-light border-start border-4 border-success' : 'bg-white border' }}">
                <div class="d-flex justify-content-between small mb-1">
                    <strong>{{ $msg->user->fio ?? 'Пользователь' }} {{ ($msg->user->role ?? 0) == 2 ? '(Администратор)' : '' }}</strong>
                    <span class="text-muted">{{ $msg->created_at->format('d.m.Y H:i') }}</span>
                </div>
                <div class="small">{{ $msg->message }}</div>
            </div>
        @empty
            <p class="text-muted small mb-0">Ответов пока нет.</p>
        @endforelse
    </div>

    @if($ticket->status != 'closed')
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <form action="{{ route('tickets.messages.store', $ticket->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Новое сообщение</label>
                    <textarea name="message" rows="3" class="form-control" required></textarea>
                </div>
                <button type="submit" class="btn btn-brand">Отправить</button>
            </form>
        </div>
    @endif
</div>
@endsection
